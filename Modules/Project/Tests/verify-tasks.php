<?php
/**
 * Chạy: docker compose --profile mysql exec -T app php Modules/Project/Tests/verify-tasks.php
 * PRJ-MF-02: tạo công việc, cây công việc, giao việc. Dữ liệu thử được rollback.
 */
require dirname(__DIR__, 3).'/vendor/autoload.php';
$app = require dirname(__DIR__, 3).'/bootstrap/app.php';
$app->instance('request', Illuminate\Http\Request::create('http://localhost'));
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();
$app->instance('env', 'testing');
config(['cache.default' => 'array', 'permission.cache.store' => 'array', 'session.driver' => 'array']);

use App\Models\{SystemModule, User};
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Project\Models\{Project, ProjectAuditEntry, ProjectMember, Task};
use Modules\Project\Services\TaskPlanning;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpKernel\Exception\HttpException;

$checks = 0;
function check(bool $test, string $message): void {
    global $checks;
    if (!$test) throw new RuntimeException('FAIL: '.$message);
    $checks++;
}
function rejects(callable $fn, string $exception, string $label): void {
    try { $fn(); } catch (Throwable $e) { check($e instanceof $exception, $label.' ('.$e::class.': '.$e->getMessage().')'); return; }
    throw new RuntimeException('FAIL: '.$label.' không bị chặn');
}
function requestAs(User $user, string $uri, string $method = 'GET', array $data = []): Symfony\Component\HttpFoundation\Response {
    global $kernel;
    Auth::forgetGuards();
    Auth::guard('web')->setUser($user);
    $req = Illuminate\Http\Request::create('http://localhost'.$uri, $method, $data, [], [], ['HTTP_ACCEPT' => 'text/html']);
    $req->setUserResolver(fn () => $user);
    return $kernel->handle($req);
}

DB::beginTransaction();
try {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Permission::findOrCreate('access Project', 'web');
    SystemModule::query()->where('code', 'Project')->update(['enabled' => true]);
    $tag = Str::random(12);
    [$manager, $member, $external, $revoked, $outsider] = array_map(function (string $name) use ($tag) {
        $user = User::create(['name' => 'MF02 '.$name, 'email' => $name.'-'.$tag.'@test.invalid', 'password' => Str::random(30)]);
        $user->givePermissionTo('access Project');
        return $user;
    }, ['manager', 'member', 'external', 'revoked', 'outsider']);
    $makeProject = function (string $status) use ($manager, $member, $external, $revoked) {
        $project = new Project();
        $project->forceFill(['code' => 'T-'.Str::random(12), 'name' => 'MF02 test', 'created_by' => $manager->id,
            'manager_id' => $manager->id, 'visibility' => 'private', 'status' => $status, 'version' => 1,
            'idempotency_key' => (string) Str::uuid(), 'creation_hash' => str_repeat('0', 64)])->save();
        foreach ([[$manager, 'member', 'active'], [$member, 'member', 'active'], [$external, 'external', 'active'], [$revoked, 'member', 'revoked']] as [$user, $role, $state]) {
            (new ProjectMember())->forceFill(['project_id' => $project->id, 'user_id' => $user->id, 'role' => $role, 'status' => $state])->save();
        }
        return $project;
    };
    $project = $makeProject('active');
    $plan = app(TaskPlanning::class);
    $data = fn (array $extra = []) => $extra + ['title' => 'Việc', 'priority' => 'normal', 'is_required' => true, 'idempotency_key' => (string) Str::uuid()];
    $create = fn (array $extra = [], ?User $by = null, ?Project $in = null) => $plan->create($by ?? $manager, ($in ?? $project)->id, $data($extra));

    // Cây công việc
    $root = $create();
    check($root->code === '1' && $root->plan_state === 'draft' && $root->status === 'todo' && $root->version === 1, 'việc đầu tiên');
    $children = [];
    for ($i = 1; $i <= 10; $i++) $children[] = $create(['parent_id' => $root->id]);
    $grandchild = $create(['parent_id' => $children[1]->id]);
    $second = $create();
    check($children[9]->code === '1.10' && $grandchild->code === '1.2.1' && $second->code === '2', 'mã theo cây');
    $codes = $plan->tree($project)->pluck('code')->all();
    check($codes === ['1', '1.1', '1.2', '1.2.1', '1.3', '1.4', '1.5', '1.6', '1.7', '1.8', '1.9', '1.10', '2'], 'thứ tự cây');

    // Gửi trùng
    $key = (string) Str::uuid();
    $first = $create(['idempotency_key' => $key]);
    check($create(['idempotency_key' => strtoupper($key)])->id === $first->id, 'gửi trùng không tạo thêm');

    // Ranh giới dự án và quyền
    $other = $makeProject('active');
    rejects(fn () => $create(['parent_id' => $root->id], null, $other), ValidationException::class, 'cha thuộc dự án khác');
    rejects(fn () => $create([], $member), AuthorizationException::class, 'thành viên thường tạo việc');
    rejects(fn () => $create([], $outsider), AuthorizationException::class, 'người ngoài tạo việc');
    rejects(fn () => $create([], null, $makeProject('draft')), AuthorizationException::class, 'dự án nháp');

    // Giao việc
    foreach ([$external, $revoked, $outsider] as $user) {
        rejects(fn () => $create(['assignee_id' => $user->id]), ValidationException::class, 'tạo và giao cho '.$user->name);
        rejects(fn () => $plan->assign($manager, $project->id, $root->id, $user->id, 1), ValidationException::class, 'giao cho '.$user->name);
    }
    $assigned = $plan->assign($manager, $project->id, $root->id, $member->id, 1);
    check($assigned->assignee_id === $member->id && $assigned->version === 2, 'giao việc tăng version');
    rejects(fn () => $plan->assign($manager, $project->id, $root->id, null, 1), HttpException::class, 'sai version');
    check($plan->assign($manager, $project->id, $root->id, $member->id, 2)->version === 2, 'giao lại đúng người cũ không đổi version');
    check($plan->assign($manager, $project->id, $root->id, null, 2)->assignee_id === null, 'bỏ giao');
    rejects(fn () => $plan->assign($member, $project->id, $root->id, $member->id, 3), AuthorizationException::class, 'thành viên thường giao việc');
    rejects(fn () => $plan->assign($manager, $other->id, $root->id, $member->id, 3), Illuminate\Database\Eloquent\ModelNotFoundException::class, 'việc của dự án khác');
    $second->update(['plan_state' => 'published']);
    rejects(fn () => $plan->assign($manager, $project->id, $second->id, $member->id, 1), ValidationException::class, 'kế hoạch đã chốt');

    // Lịch sử thao tác
    $audits = fn (string $action) => ProjectAuditEntry::where('project_id', $project->id)->where('action', $action)->count();
    check($audits('task.created') === Task::where('project_id', $project->id)->count(), 'mỗi việc một dòng audit');
    check($audits('task.assigned') === 2, 'audit giao việc');

    // Giao diện và đường dẫn trực tiếp
    $url = '/modules/project/projects/'.$project->id.'/tasks';
    $plan->assign($manager, $project->id, $root->id, $member->id, 3);
    ProjectMember::where('project_id', $project->id)->where('user_id', $member->id)->update(['status' => 'revoked']);
    $page = requestAs($manager, $url);
    check($page->getStatusCode() === 200 && str_contains($page->getContent(), '1.2.1') && str_contains($page->getContent(), 'đã rời dự án'), 'trang của chủ trì');
    ProjectMember::where('project_id', $project->id)->where('user_id', $member->id)->update(['status' => 'active']);
    $page = requestAs($member, $url);
    check($page->getStatusCode() === 200 && !str_contains($page->getContent(), 'Thêm công việc'), 'thành viên chỉ xem');
    foreach ([$external, $revoked, $outsider] as $user) check(requestAs($user, $url)->getStatusCode() === 404, $user->name.' mở thẳng đường dẫn');
    $page = requestAs($manager, '/modules/project/projects/'.$project->id);
    check($page->getStatusCode() === 200 && str_contains($page->getContent(), $url), 'tab Công việc ở trang dự án');

    echo 'PASS: '.$checks.' kiểm tra; dữ liệu thử đã rollback.'.PHP_EOL;
} finally {
    while (DB::transactionLevel() > 0) DB::rollBack();
    Auth::forgetGuards();
    app(PermissionRegistrar::class)->forgetCachedPermissions();
}
