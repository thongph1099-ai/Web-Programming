# Khai báo custom Project

File dùng chung của nhóm module Project, mỗi luồng một mục theo mã yêu cầu (mẫu ở `CUSTOMIZATION_GUIDE.md` §4).

## PRJ-MF-02 — Phân rã công việc và lập kế hoạch

> Trạng thái: **đề xuất tuần 1, chưa chốt**. Chỗ ghi **[chờ xác nhận – MF-0x]** là phần của luồng khác, được đề xuất tạm để bảng MF-02 hoàn chỉnh; người phụ trách luồng đó sửa lại cho khớp. Chỗ ghi **chưa xác nhận** là quyết định chưa có nguồn, chờ Leader/chủ nghiệp vụ chốt.

- **Mã thay đổi / người phụ trách:** PRJ-MF-02 / Nguyễn Thanh Tuấn.
- **FR, MF, AC liên quan:** PRJ-FR-02, PRJ-MF-02, PRJ-AC-02, PRJ-RQ-CORE-02.
- **Phần mềm tham khảo:**
  - Odoo 18 — [Sub-tasks](https://www.odoo.com/documentation/18.0/applications/services/project/tasks/sub-tasks.html): task cha – task con. `REQUIREMENTS.md` gán nguồn này cho PRJ-MF-02.
  - Odoo 18 — [Task dependencies](https://www.odoo.com/documentation/18.0/applications/services/project/tasks/task_dependencies.html): task bị chặn bởi task khác. `REQUIREMENTS.md` gán nguồn này cho PRJ-MF-03; MF-02 chỉ dùng phần khai báo quan hệ phụ thuộc.
- **Phần giữ nguyên từ nguồn / requirements:**
  - Cây công việc (task con) — Odoo Sub-tasks; MF-02 bước 1.
  - Phụ thuộc giữa các task — Odoo Task dependencies; MF-02 bước 3.
  - Thuộc tính công việc: người nhận, ưu tiên, hạn, phụ thuộc, ước lượng — `REQUIREMENTS.md` mục 4.
  - Trạng thái Chờ làm → Đang làm → Chờ kiểm tra → Hoàn tất; Bị chặn — `REQUIREMENTS.md` mục 4.
  - Chặn phụ thuộc vòng và chặn giao cho người không có quyền tham gia — PRJ-AC-02; kiểm tra cha–con và phụ thuộc trước khi công bố — PRJ-RQ-CORE-02.
  - Chốt kế hoạch làm cơ sở theo dõi — MF-02 bước 5 (căn cứ cho `plan_state`).
  - Việc bắt buộc (`is_required`) — PRJ-RQ-CORE-04 ("required tasks", chặn bàn giao khi task bắt buộc chưa done) và MF-05 ("còn việc bắt buộc: chặn đóng").
  - Không xóa cứng task đã chốt kế hoạch — MF-05 "hoàn tất dự án không xóa giờ công, tài liệu và chi phí", PRJ-AC-05 "sau đóng, lịch sử vẫn xem được", PRJ-RQ-CORE-03 "giữ lịch sử".
  - Tiền tố tên bảng `prj_` — `CUSTOMIZATION_GUIDE.md` §7 mục 5.
  - Điều chỉnh phải giữ lý do — `REQUIREMENTS.md` mục 4: "các nhánh hủy, từ chối hoặc điều chỉnh phải giữ lý do và liên kết bản gốc". Sửa hạn/ước lượng/người nhận sau khi chốt kế hoạch phải kèm lý do.
  - Lưu người thao tác, thời điểm, trạng thái trước/sau và lý do cho thao tác nhạy cảm — `REQUIREMENTS.md` mục 8 "Truy vết".
  - Việc phụ thuộc hoặc bị chặn phải hiển thị nguyên nhân — `REQUIREMENTS.md` mục 5 quy tắc 2 (giao diện tuần 2–3).
  - Chỉ lập kế hoạch khi dự án còn hoạt động — tiền điều kiện MF-02; trạng thái dự án theo `REQUIREMENTS.md` mục 4 (Nháp → Đang thực hiện → Tạm dừng → Hoàn tất/Hủy).
  - Cộng tác viên ngoài chỉ đọc task được chia sẻ — PRJ-RQ-CORE-01.
- **Cần chủ nghiệp vụ xác nhận (chưa có nguồn):**
  - Ngưỡng quá tải.
  - Sửa hạn/ước lượng sau khi chốt kế hoạch có cần **duyệt** không (lý do thì đã bắt buộc) — "baseline/scope change" là điểm G0 của requirements.
  - Hủy một task đã chốt kế hoạch: requirements không có trạng thái "Hủy" cho công việc; cần chốt cách hủy (có lý do) vì task đã chốt không xóa cứng.
  - Danh sách mức ưu tiên — requirements chỉ ghi "ưu tiên", đề xuất `low` / `normal` / `high` / `urgent`.
  - Giá trị mặc định của `is_required` (đề xuất `true`).
  - Task đang giao cho thành viên bị gỡ khỏi dự án xử lý thế nào (requirements chỉ yêu cầu "kiểm tra phân quyền khi đổi thành viên").
- **Phạm vi đợt này (tuần 1):** chỉ đề xuất bảng `prj_tasks`, `prj_task_dependencies`. Chưa có migration, model, route, giao diện (tuần 2–3).
- **Route, method, request/response:** chưa thiết kế (tuần 2).
- **Vai trò, permission:** `access Project` cấp module; cấp bản ghi dùng hàm kiểm tra quyền dùng chung của MF-01 **[chờ xác nhận – MF-01]**. Chỉ Quản lý dự án tạo/sửa kế hoạch; người nhận việc phải là thành viên dự án; chỉ thao tác khi dự án ở trạng thái còn hoạt động. Cộng tác viên ngoài chỉ đọc task được chia sẻ — cách đánh dấu chia sẻ (cột trên `prj_tasks` hay bảng riêng) **[chờ xác nhận – MF-01]**.
- **Bảng dữ liệu:** xem mục [Bảng đề xuất](#bảng-đề-xuất). Dữ liệu gốc của `prj_tasks`, `prj_task_dependencies` thuộc MF-02; `status` sau khi tạo thuộc MF-03.
  - Tiền tố `prj_` theo `CUSTOMIZATION_GUIDE.md` §7 mục 5 (tránh trùng tên bảng giữa phân hệ, như `ai_*` của module AI); quy tắc áp dụng cho bảng của mọi luồng (vd. `prj_projects`, `prj_project_members`).
  - Người nhận việc trỏ `users.id`. Theo "Ranh giới dữ liệu dùng chung" (`REQUIREMENTS.md`), hồ sơ nhân viên thuộc Employees; Employees chưa được làm nên tạm dùng tài khoản người dùng, tích hợp Employees ghi `pending`.
- **Migration:** chưa viết. Khi viết: Schema Builder, không ENUM / SQL riêng của từng DB, tên index ngắn tiền tố `prj_`, chạy được MySQL / PostgreSQL / SQL Server; migration nạp qua provider của MF-01.
- **Service, idempotency:** tạo task có `idempotency_key` (unique theo dự án); sửa task kiểm tra `version` trong transaction có `lockForUpdate`, lệch → 409; thêm phụ thuộc kiểm tra vòng trong transaction (theo mẫu `app/Training/Drafts.php`). Mỗi thao tác tạo/sửa/thêm phụ thuộc/chốt kế hoạch ghi audit qua hàm audit dùng chung của MF-01 **[chờ xác nhận – MF-01]**: người thao tác, thời điểm, giá trị trước/sau, lý do; không ghi nguyên payload.
- **Config/env mới:** không.
- **Phụ thuộc / hợp đồng tích hợp:** xem mục [Liên quan luồng khác](#liên-quan-luồng-khác).
- **Kiểm tra ánh xạ AC (dự kiến tuần 3):** A → B rồi B → A bị chặn; cha–con vòng bị chặn; giao cho người ngoài dự án bị chặn; hai người sửa cùng `version` → 409; gửi trùng `idempotency_key` không tạo thêm task.
- **Triển khai, smoke test, khôi phục:** chưa có.
- **AI:** MF-06 (gợi ý WBS) nhập kết quả vào `prj_tasks` ở `plan_state = draft`, Quản lý xác nhận mới `published`; `source_ref` giữ liên kết tới brief. Dữ liệu/train MF-06 từ tuần 3.
- **Người review / Leader tích hợp / PR:** Leader. Nơi push nhánh và mở PR theo hướng dẫn của Leader.

### Bảng đề xuất

#### `prj_tasks`

| Cột                        | Kiểu                   | Null  | Ghi chú                                                                                                                     |
| -------------------------- | ---------------------- | ----- | --------------------------------------------------------------------------------------------------------------------------- |
| `id`                       | `id()`                 |       |                                                                                                                             |
| `project_id`               | FK → `prj_projects.id` | không | **[chờ xác nhận – MF-01]** giả định bigint tự tăng; `restrict` khi xóa                                                      |
| `parent_id`                | FK → `prj_tasks.id`    | có    | Cây công việc; không vòng, cùng dự án                                                                                       |
| `code`                     | string(40)             | không | Mã trong dự án, vd. `1.2.3`                                                                                                 |
| `title`                    | string(200)            | không |                                                                                                                             |
| `description`              | text                   | có    |                                                                                                                             |
| `expected_result`          | text                   | có    | Kết quả mong đợi / tiêu chí hoàn tất (MF-02 bước 2)                                                                         |
| `source_ref`               | string(200)            | có    | Liên kết yêu cầu/brief (RQ-CORE-02 "requirement links")                                                                     |
| `estimate_minutes`         | unsignedInteger        | có    | Ước lượng, số nguyên phút                                                                                                   |
| `start_on`                 | date                   | có    |                                                                                                                             |
| `due_on`                   | date                   | có    | Không trước `start_on`                                                                                                      |
| `priority`                 | string(16)             | không | `low` / `normal` / `high` / `urgent`, mặc định `normal` — **chưa xác nhận**                                                 |
| `assignee_id`              | FK → `users.id`        | có    | Phải là thành viên dự án                                                                                                    |
| `milestone_id`             | bigint                 | có    | **[chờ xác nhận – MF-04]** nối FK khi có bảng mốc                                                                           |
| `is_required`              | boolean                | không | Việc bắt buộc (RQ-CORE-04, MF-05); mặc định `true` — **chưa xác nhận**; MF-04 dùng khi nghiệm thu, MF-05 khi rà việc còn mở |
| `plan_state`               | string(16)             | không | `draft` / `published`, mặc định `draft` (căn cứ MF-02 bước 5)                                                               |
| `status`                   | string(24)             | không | Mặc định `todo`; **[chờ xác nhận – MF-03]**                                                                                 |
| `version`                  | unsignedInteger        | không | Mặc định 1, mỗi lần sửa +1                                                                                                  |
| `idempotency_key`          | uuid                   | không | Chống gửi trùng                                                                                                             |
| `created_by`               | FK → `users.id`        | không |                                                                                                                             |
| `created_at`, `updated_at` | timestamps             |       |                                                                                                                             |

| Index                         | Cột                             | Loại   |
| ----------------------------- | ------------------------------- | ------ |
| `prj_task_code_uq`            | `project_id`, `code`            | unique |
| `prj_task_idem_uq`            | `project_id`, `idempotency_key` | unique |
| `prj_task_parent_idx`         | `parent_id`                     | index  |
| `prj_task_assignee_idx`       | `assignee_id`, `status`         | index  |
| `prj_task_project_status_idx` | `project_id`, `status`          | index  |
| `prj_task_milestone_idx`      | `milestone_id`                  | index  |

Không xóa cứng task đã `published` (giữ lịch sử — MF-05, PRJ-AC-05, PRJ-RQ-CORE-03); task `draft` được xóa.

#### `prj_task_dependencies`

`task_id` phải chờ `depends_on_task_id` xong (kết thúc → bắt đầu).

| Cột                  | Kiểu                   | Null  | Ghi chú                  |
| -------------------- | ---------------------- | ----- | ------------------------ |
| `id`                 | `id()`                 |       |                          |
| `project_id`         | FK → `prj_projects.id` | không | Kiểm tra vòng theo dự án |
| `task_id`            | FK → `prj_tasks.id`    | không | Task phải chờ            |
| `depends_on_task_id` | FK → `prj_tasks.id`    | không | Task được chờ            |
| `created_by`         | FK → `users.id`        | không |                          |
| `created_at`         | timestamp              |       |                          |

| Index                 | Cột                             | Loại   |
| --------------------- | ------------------------------- | ------ |
| `prj_dep_pair_uq`     | `task_id`, `depends_on_task_id` | unique |
| `prj_dep_project_idx` | `project_id`                    | index  |
| `prj_dep_on_idx`      | `depends_on_task_id`            | index  |

Quy tắc ở service: không tự phụ thuộc; hai task cùng dự án; không vòng — gom cạnh của dự án + cạnh mới, gọi `App\Training\DependencyGraph::inspect()`, có vòng thì chặn lưu; khóa dòng dự án trước khi kiểm tra để hai người thêm cùng lúc không lọt vòng.

#### Trạng thái `status` — [chờ xác nhận – MF-03]

Theo mục 4 `REQUIREMENTS.md`: `todo` (Chờ làm) → `in_progress` (Đang làm) → `review` (Chờ kiểm tra) → `done` (Hoàn tất); `blocked` (Bị chặn, không tính là xong — AC-03). MF-02 tạo task với `todo`; đổi `status` sau đó thuộc MF-03, tăng `version` và ghi lịch sử.

### Liên quan luồng khác

| Luồng | MF-02 giả định                                                                                                                                              | Cần xác nhận                                                                                                                                |
| ----- | ----------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------- |
| MF-01 | `prj_projects.id` bigint; `prj_project_members(project_id, user_id, role)`; có hàm kiểm tra quyền và hàm audit dùng chung; `prj_projects.status` dạng chuỗi | Kiểu ID, vai trò, tên hàm quyền/audit; giá trị trạng thái dự án "còn hoạt động"; cách đánh dấu task chia sẻ cho cộng tác viên ngoài         |
| MF-03 | `status`, `version` nằm ở `prj_tasks`; MF-03 đổi `status`; bảng lịch sử của MF-03 trỏ `prj_tasks.id`                                                        | Ranh giới này; lịch sử đổi hạn/ước lượng/người nhận lưu ở bảng MF-03 hay bảng riêng của MF-02                                               |
| MF-04 | Sở hữu bảng mốc, `id` bigint; dùng `is_required` khi nghiệm thu (RQ-CORE-04)                                                                                | Tên bảng, kiểu ID; MF-01 bước 3 "khai báo mốc chính" có dùng chung bảng này không; việc bắt buộc đánh dấu ở task hay theo checklist của mốc |
| MF-05 | Việc còn mở = `plan_state = published` và `status ≠ done`, có `is_required`                                                                                 | Cần thêm trường nào                                                                                                                         |
| MF-07 | Cần lịch task, phụ thuộc và lịch sử đổi hạn/ước lượng                                                                                                       | Thời điểm chốt dữ liệu (cutoff), trường cần lấy                                                                                             |

### Sơ đồ

```mermaid
erDiagram
    users ||--o{ prj_tasks : "assignee_id / created_by"
    prj_projects ||--o{ prj_tasks : "project_id (MF-01)"
    prj_tasks ||--o{ prj_tasks : "parent_id"
    prj_tasks ||--o{ prj_task_dependencies : "task_id"
    prj_tasks ||--o{ prj_task_dependencies : "depends_on_task_id"
    prj_milestones |o--o{ prj_tasks : "milestone_id (MF-04, nối sau)"
    prj_tasks ||--o{ prj_task_history : "MF-03, tên tạm"
```

`prj_projects`, `prj_milestones`, `prj_task_history` là tên tạm cho bảng của MF-01, MF-04, MF-03.

## PRJ-MF-01 — Khởi tạo dự án và phân quyền

> Trạng thái: Đề xuất tuần 1, chờ nhóm xác nhận.
> Code tuần 1 chỉ gồm provider; chưa có migration/service nghiệp vụ.

### 1. Phạm vi và căn cứ

- Người phụ trách: Nguyễn Gia Hiếu.
- Mã yêu cầu: PRJ-FR-01, PRJ-MF-01, PRJ-AC-01,
  PRJ-RQ-CORE-01.
- Căn cứ: REQUIREMENTS.md của Project, mục 3–6, 8, 11–12;
  CUSTOMIZATION_GUIDE.md; Examples/README.md.
- Nguồn tham khảo theo mục 11:
  Odoo 18 — Project management:
  https://www.odoo.com/documentation/18.0/applications/services/project/project_management.html
- Nguồn dùng làm căn cứ phạm vi; chính sách quyền cụ thể
  cần được xác nhận trước khi triển khai.

Tuần 1:

- Provider nạp toàn bộ migration/view.
- Đề xuất schema dự án, thành viên và audit.
- Chốt trạng thái/version, quyền/audit và giao diện chung.
- Phối hợp Tuấn chuẩn bị nguồn dữ liệu MF-06.

Tuần 2 trở đi:

- Migration, model, service, endpoint và giao diện.
- Tạo/sửa nháp, danh sách, chi tiết, thành viên, bắt đầu dự án.
- Mốc/tài liệu nền tích hợp với MF-04.

### 2. Schema nền đề xuất

Dùng tiền tố prj\_, ID bigint tự tăng, thống nhất với MF-02.

#### prj_projects

| Cột                    | Kiểu dự kiến            | Quy tắc                            |
| ---------------------- | ----------------------- | ---------------------------------- |
| id                     | id()                    | Primary key                        |
| code                   | string(50)              | Phạm vi unique cần chốt            |
| name                   | string(255)             | Bắt buộc                           |
| objective              | text, nullable          | Mục tiêu; bắt buộc trước khi start |
| scope                  | text, nullable          | Phạm vi                            |
| created_by             | FK users.id             | Server lấy từ user đăng nhập       |
| manager_id             | FK users.id, nullable   | Thiếu chủ trì thì giữ draft        |
| start_on, due_on       | date, nullable          | due_on không trước start_on        |
| reference_budget       | decimal(19,4), nullable | Ngân sách tham chiếu               |
| currency               | string(3), nullable     | Đi cùng ngân sách                  |
| visibility             | string(24)              | Đề xuất private                    |
| status                 | string(24)              | Mặc định draft                     |
| version                | unsignedInteger         | Mặc định 1                         |
| idempotency_key        | uuid                    | Mã yêu cầu tạo                     |
| creation_hash          | string(64)              | Hash input tạo, bất biến           |
| created_at, updated_at | timestamps              |                                    |

- Unique: created_by + idempotency_key.
- Index: manager_id + status.
- Khóa ngoại users dùng restrict; không cascade xóa lịch sử.
- Không nhận created_by/status/version thực tế tùy ý từ client.
- Code, tiền tệ và độ chính xác ngân sách phải chốt trước migration.
- Không dùng float cho tiền.

Nguồn customer và phạm vi doanh nghiệp/đơn vị: chờ xác nhận.
Không tự tạo dữ liệu gốc thay module sở hữu.
Các phần bắt buộc còn thiếu phải bổ sung trước triển khai liên quan;
chưa coi RQ-CORE-01 hoàn tất.

#### prj_project_members

| Cột                    | Kiểu dự kiến       | Quy tắc                              |
| ---------------------- | ------------------ | ------------------------------------ |
| id                     | id()               | Primary key                          |
| project_id             | FK prj_projects.id | Không nullable                       |
| user_id                | FK users.id        | Không nullable                       |
| role                   | string(24)         | Đề xuất member / acceptor / external |
| status                 | string(24)         | Đề xuất active / revoked             |
| created_at, updated_at | timestamps         |                                      |

- Unique: project_id + user_id.
- Index: user_id + status.
- Chủ trì xác định bởi prj_projects.manager_id,
  không lưu thêm role manager.
- Chủ trì phải có membership nội bộ active.
- acceptor không tự được duyệt mọi mốc;
  MF-04 kiểm tra người được phân công.
- Thu hồi membership giữ lịch sử.
- Xử lý task đang giao khi thu hồi thành viên:
  chờ chốt cùng MF-02/MF-03.

#### prj_project_audits

| Cột                     | Kiểu dự kiến          | Quy tắc                       |
| ----------------------- | --------------------- | ----------------------------- |
| id                      | id()                  | Primary key                   |
| project_id              | FK prj_projects.id    | Dự án liên quan               |
| actor_id                | FK users.id           | Người thực hiện               |
| action                  | string(100)           | Server xác định               |
| subject_type            | string(50)            | Loại đối tượng theo allowlist |
| subject_id              | bigint                | ID đối tượng                  |
| before_data, after_data | json, nullable        | Chỉ trường được phép lưu      |
| reason                  | text, nullable        | Lý do                         |
| request_id              | string(100), nullable | Truy vết                      |
| created_at              | timestamp             | Thời điểm                     |

- Index: project_id + created_at; subject_type + subject_id.
- Ghi cùng transaction với thay đổi nghiệp vụ.
- Không có nghiệp vụ sửa/xóa audit.
- Không cascade xóa user/project làm mất audit.
- Không lưu secret hoặc toàn bộ payload nhạy cảm.
- request_id không thay thế cơ chế chống trùng.

### 3. Trạng thái và version

Trạng thái dự án:

- draft, active, paused, completed, cancelled.
  (nháp, đang hoạt động, tạm dừng, đã hoàn tất, đã hủy)

MF-01 phụ trách tạo/sửa draft và draft → active.
Thiếu chủ trì không được chuyển active.

Đề xuất MF-02 chỉ sửa kế hoạch khi project active.
Nếu cần lập kế hoạch ở draft hoặc sửa ở paused,
nhóm phải xác nhận trước.

Quy tắc version:

- Request sửa gửi expected_version.
- Trong transaction: khóa project, kiểm tra quyền và version.
- Sai version trả 409, không tự ghi đè.
- Thay đổi project/membership/chủ trì tăng version dự án.
- Version task do MF-02/MF-03 quản lý riêng.
- Khi cùng chạm dữ liệu: thống nhất lock project trước task/
  đối tượng con để tránh đảo thứ tự khóa.

Chống tạo trùng:

- Cùng người tạo, cùng key/cùng input: không tạo thêm.
- Cùng key/khác input: trả 409.
- Unique constraint bảo vệ request đồng thời.
- Replay vẫn kiểm tra quyền hiện tại.
- creation_hash không thay đổi khi project được sửa.

### 4. Ma trận quyền đề xuất

Mọi trường hợp cần access Project và kiểm tra quyền bản ghi.

| Thao tác            | Người tạo draft chưa có chủ trì | Chủ trì        | member | acceptor       | external |
| ------------------- | ------------------------------- | -------------- | ------ | -------------- | -------- |
| Xem toàn bộ project | Có                              | Có             | Có     | Có             | Không    |
| Sửa draft           | Có                              | Có             | Không  | Không          | Không    |
| Quản lý thành viên  | Có                              | Có             | Không  | Không          | Không    |
| Xác nhận start      | Không                           | Có             | Không  | Không          | Không    |
| Xem audit           | Có                              | Có             | Không  | Không          | Không    |
| Duyệt nghiệm thu    | Không mặc định                  | Không mặc định | Không  | Theo phân công | Không    |

- External chỉ đọc task được chia sẻ qua quyền task của MF-02.
- Người ngoài không đọc dữ liệu riêng qua URL, danh sách hoặc file.
- Quyền đặc biệt của người tạo chỉ áp dụng draft chưa có chủ trì.
- Sau bàn giao, người tạo cần tư cách truy cập hợp lệ.
- Quyền xem task/tài liệu vẫn phải kiểm tra riêng.

Chờ Lead xác nhận:

- Ai được tạo project.
- Ma trận trên và quyền đổi chủ trì.
- Chính sách Super Admin.
- Điều kiện thêm người ngoài phạm vi.
- Điều kiện dữ liệu bắt buộc trước start.
- Retention và quyền xem audit.

Core có Super Admin Gate bypass; implementation phải xử lý rõ,
không mặc định Policy có thể chặn bypass hiện tại.

### 5. Hợp đồng quyền/audit

Namespace: Modules\Project\Services.

ProjectAccess:

```php
public function authorizeCreate(User $user): void;

public function authorize(
    User $user,
    string $ability,
    Project $project
): void;

public function readableProjects(User $user): Builder;
```

- Builder là Eloquent Builder của Project, caller tiếp tục phân trang.
- Ability: view, update, manage_members, start, view_audit.
- Không đủ quyền: AuthorizationException, HTTP 403.
- Query đã scope không thấy hồ sơ: HTTP 404.
- Không đưa project vào danh sách đầy đủ chỉ vì có task được share.
- Kiểm tra quyền không thay thế kiểm tra trạng thái/version.

ProjectAudit:

```php
public function record(
    User $actor,
    Project $project,
    string $action,
    Model $subject,
    array $before,
    array $after,
    ?string $reason = null,
    ?string $requestId = null
): void;
```

- Caller mở transaction; audit lỗi phải rollback nghiệp vụ.
- Actor lấy từ server, subject thuộc đúng project.
- Action/subject và trường before/after theo allowlist.
- Dùng chung cho các luồng; không ghi audit thành công khi request fail.

Đây là hợp đồng thiết kế, chưa có implementation.
Đầu tuần 2 dự kiến bàn giao bản dùng được và ví dụ gọi.

### 6. Giao diện chung

Đề xuất view cha: project::layouts.app.

Quy ước Blade:

- title: Tiêu đề trình duyệt.
- page-title: Tiêu đề trang.
- actions: Nút thao tác theo quyền.
- content: Nội dung từng luồng.
- scripts: Script riêng khi cần.

Thành phần chung:

- Header ERP, tên module và đăng xuất.
- Điều hướng dự án và breadcrumbs.
- Thông báo thành công, validation, conflict và không đủ quyền.
- Nhãn trạng thái thống nhất; ngày/tiền có đơn vị rõ.
- Các luồng tự làm nội dung trang và dùng chung layout.
- Không gọi route chưa tồn tại trong menu.
- Không dùng việc ẩn menu/nút thay cho quyền server.
- Escape nội dung; form ghi dữ liệu có CSRF.
- Asset của layout Project dùng nội bộ.

Tuần 1 chốt quy ước; tuần 2 bàn giao layout dùng được.
Chưa tạo giao diện hoặc route giả chỉ để minh họa.

### 7. Hợp đồng với các luồng khác

- MF-02:
  - project_id → prj_projects.id bigint.
  - Dùng membership và quyền/audit trên.
  - Cùng chốt chia sẻ task cho external.
  - Đề xuất dữ liệu task share do MF-02 sở hữu.
- MF-03:
  - Trạng thái/version task theo hợp đồng với MF-02.
  - Audit nghiệp vụ chung không thay lịch sử tiến độ phục vụ MF-07.
- MF-04:
  - Dùng chung mốc/deliverable và liên kết tài liệu nền.
  - Chốt service/schema trước khi hoàn tất MF-01.
  - Không tạo kho mốc/tài liệu trùng.
- MF-05:
  - Dùng status/version và quyền/audit chung.
  - Quy tắc đóng/mở lại thuộc MF-05.

### 8. Route, migration, kiểm thử và triển khai

- Route/request/response cụ thể: bổ sung trước khi viết endpoint.
- Route có auth, access Project và quyền bản ghi.
- Scanner hiện có bọc module.active.
- Giữ examples, không đăng ký trùng route.
- Không thêm dependency/env/queue cho đợt dựng nền.

Migration tuần 2:

- Schema Builder, không DB ENUM/SQL riêng driver.
- Tên index/foreign key ngắn.
- Không sửa migration đã chạy.
- Có kế hoạch nâng cấp, backup/phục hồi trước chạy chung.
- Không dùng migrate:fresh hoặc xóa volume để sửa lỗi.
- Driver chưa kiểm tra phải ghi rõ.

Kiểm thử nghiệp vụ dự kiến:

- Thiếu chủ trì giữ draft.
- Người ngoài không đọc/sửa dữ liệu riêng.
- External chỉ thấy task được chia sẻ.
- Thu hồi thành viên mất quyền tương ứng.
- Sửa cùng version có conflict.
- Request trùng không tạo thêm project/audit.
- Audit lỗi thì nghiệp vụ rollback.
- Tắt Project chặn endpoint.

Tuần 1:

- Kiểm tra cú pháp provider.
- Kiểm tra ứng dụng khởi động và Project được nhận diện.
- Mở được bài mẫu Project.
- Không đổi DB; phục hồi bằng revert code.

Kết quả: Chưa kiểm tra.
Review/PR: <Leader>.

## PRJ-MF-06 — Chuẩn bị dữ liệu tuần 1

- Người phụ trách: Nguyễn Gia Hiếu và Nguyễn Thanh Tuấn.
- Yêu cầu: PRJ-FR-06, PRJ-MF-06, PRJ-AC-06,
  PRJ-AI-01-RQ-01..03.
- Căn cứ: Project REQUIREMENTS.md mục 13.1
  và AI_REQUIREMENTS_STANDARD.md.
- Trạng thái: Khảo sát nguồn dữ liệu, chưa huấn luyện.

### Input và nhãn

Input:

- Brief dự án có quyền sử dụng, được chia câu/đoạn có ID.
- Deliverable, mốc, ràng buộc và thông tin liên quan.
- Giới hạn số task/cấp theo protocol được chốt.

Nhãn:

- Cây WBS do người có năng lực review.
- Mỗi node có nội dung, quan hệ cha–con, phụ thuộc,
  effort ước lượng và tham chiếu yêu cầu nguồn.
- Effort thống nhất đơn vị phút với estimate_minutes của MF-02.
- Không dùng output model chưa review làm ground truth.

Định dạng:

- JSON; tên trường và mapping sang prj_tasks do Hiếu/Tuấn chốt.
- ID node tạm của output không được coi là ID database.
- source_ref phải trỏ được tới câu/đoạn brief trong hồ sơ nguồn.
- Kết quả AI giữ riêng trước khi được xác nhận áp dụng.

### Quy mô và chia tập

- Ít nhất 500 cặp độc lập, 20 biến thể.
- Test ít nhất 100 input và 5 biến thể chưa thấy.
- Group theo brief/schema family để chống leakage.
- Chốt tỷ lệ split trước train, bảo đảm đủ test.
- Dữ liệu tổng hợp chỉ bổ sung train/stress test/fixture;
  không thay test độc lập hợp pháp bằng test tự sinh theo rule.

### Khảo sát nguồn

### Phân công tuần 1

- Hiếu:
  - Phối hợp tìm nguồn và kiểm tra quyền sử dụng.
  - Chốt input/output và yêu cầu giao diện duyệt.
  - Review các mẫu ban đầu cùng Tuấn.
- Tuấn:
  - Chốt mapping WBS sang task/dependency.
  - Đề xuất pipeline dữ liệu, protocol và validator.
- Cả hai:
  - Chốt hướng dẫn nhãn, schema family, split và phần cứng.
  - Báo Lead ngay nếu chưa đủ điều kiện dữ liệu.

### Bàn giao tuần 1

- Danh sách nguồn có trạng thái xác minh.
- Định dạng và hướng dẫn gán nhãn ban đầu.
- Mẫu đã review nếu có, lưu đúng nơi được phép.
- Kế hoạch đạt quy mô dữ liệu và nguồn lực.
- Kết luận khả thi/chưa khả thi ở G0.

Nếu chưa có nguồn phù hợp:
ghi chưa đủ điều kiện, không tuyên bố hoàn thành dữ liệu.

Kết quả thực tế: <Bổ sung sau khi khảo sát>.


## PRJ-MF-04 — Nghiệm thu mốc bàn giao

> Đề xuất tuần 1, chưa có code.

- **Phụ trách:** Phạm Hoàng Thông. **Mã:** PRJ-FR-04, PRJ-MF-04, PRJ-AC-04, PRJ-RQ-CORE-04.
- **Tham khảo:** [Odoo 18, Task stages and statuses](https://www.odoo.com/documentation/18.0/applications/services/project/tasks/task_stages_statuses.html)
- **Luồng:** nộp minh chứng → đề nghị nghiệm thu → chấp nhận hoặc trả lại kèm lý do.
- **Trạng thái mốc:** `planned` → `submitted` → `accepted` / `returned`.

| Bảng | Lưu gì |
|---|---|
| `prj_milestones` | mốc: dự án, tên, hạn, người duyệt, trạng thái, version |
| `prj_deliverables` | sản phẩm bàn giao của mốc |
| `prj_acceptance_criteria` | tiêu chí của mốc |
| `prj_evidences` | file minh chứng, số phiên bản, người nộp |
| `prj_acceptances` | kết quả, lý do, người duyệt, thời điểm |
| `prj_acceptance_items` | từng tiêu chí đạt hay không, theo bản minh chứng nào |

**Quy tắc**

- Thiếu minh chứng hoặc việc bắt buộc chưa `done` thì không được gửi duyệt.
- Người nộp không được tự duyệt. Trả lại phải có lý do.
- Nộp lại là tạo phiên bản mới, không ghi đè.
- Kiểm tra quyền và ghi nhật ký theo MF-01; hai người sửa cùng lúc thì báo 409; gửi trùng không tạo thêm.

**Liên quan:** dùng dự án, quyền, audit, layout của MF-01 và công việc của MF-02, MF-03. MF-01, MF-05 dùng bảng mốc.

**Phạm vi và kỹ thuật**

- **Đợt này:** nộp minh chứng, duyệt, trả lại, xem lịch sử. **Chưa làm:** xuất hóa đơn, khách ngoài tự nghiệm thu.
- **Đường dẫn dự kiến:** dưới `/modules/project/milestones` (xem, nộp, chấp nhận, trả lại), chi tiết bổ sung tuần 2.
- **Migration:** tạo bảng mới, viết từ tuần 2; không có dữ liệu cũ cần chuyển.
- **Queue, biến môi trường:** chưa cần.
- **Triển khai, khôi phục:** bổ sung khi có code.
- **Review:** Leader; PR của nhánh `PRJ-MF-04-de-xuat-bang`.

**Chờ chốt:** quyền nộp/duyệt trong `ProjectAccess`; ai tạo bảng tài liệu nền; loại file và dung lượng.

**Kiểm tra:** chưa chạy.

