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

| Cột | Kiểu | Null | Ghi chú |
|---|---|---|---|
| `id` | `id()` | | |
| `project_id` | FK → `prj_projects.id` | không | **[chờ xác nhận – MF-01]** giả định bigint tự tăng; `restrict` khi xóa |
| `parent_id` | FK → `prj_tasks.id` | có | Cây công việc; không vòng, cùng dự án |
| `code` | string(40) | không | Mã trong dự án, vd. `1.2.3` |
| `title` | string(200) | không | |
| `description` | text | có | |
| `expected_result` | text | có | Kết quả mong đợi / tiêu chí hoàn tất (MF-02 bước 2) |
| `source_ref` | string(200) | có | Liên kết yêu cầu/brief (RQ-CORE-02 "requirement links") |
| `estimate_minutes` | unsignedInteger | có | Ước lượng, số nguyên phút |
| `start_on` | date | có | |
| `due_on` | date | có | Không trước `start_on` |
| `priority` | string(16) | không | `low` / `normal` / `high` / `urgent`, mặc định `normal` — **chưa xác nhận** |
| `assignee_id` | FK → `users.id` | có | Phải là thành viên dự án |
| `milestone_id` | bigint | có | **[chờ xác nhận – MF-04]** nối FK khi có bảng mốc |
| `is_required` | boolean | không | Việc bắt buộc (RQ-CORE-04, MF-05); mặc định `true` — **chưa xác nhận**; MF-04 dùng khi nghiệm thu, MF-05 khi rà việc còn mở |
| `plan_state` | string(16) | không | `draft` / `published`, mặc định `draft` (căn cứ MF-02 bước 5) |
| `status` | string(24) | không | Mặc định `todo`; **[chờ xác nhận – MF-03]** |
| `version` | unsignedInteger | không | Mặc định 1, mỗi lần sửa +1 |
| `idempotency_key` | uuid | không | Chống gửi trùng |
| `created_by` | FK → `users.id` | không | |
| `created_at`, `updated_at` | timestamps | | |

| Index | Cột | Loại |
|---|---|---|
| `prj_task_code_uq` | `project_id`, `code` | unique |
| `prj_task_idem_uq` | `project_id`, `idempotency_key` | unique |
| `prj_task_parent_idx` | `parent_id` | index |
| `prj_task_assignee_idx` | `assignee_id`, `status` | index |
| `prj_task_project_status_idx` | `project_id`, `status` | index |
| `prj_task_milestone_idx` | `milestone_id` | index |

Không xóa cứng task đã `published` (giữ lịch sử — MF-05, PRJ-AC-05, PRJ-RQ-CORE-03); task `draft` được xóa.

#### `prj_task_dependencies`

`task_id` phải chờ `depends_on_task_id` xong (kết thúc → bắt đầu).

| Cột | Kiểu | Null | Ghi chú |
|---|---|---|---|
| `id` | `id()` | | |
| `project_id` | FK → `prj_projects.id` | không | Kiểm tra vòng theo dự án |
| `task_id` | FK → `prj_tasks.id` | không | Task phải chờ |
| `depends_on_task_id` | FK → `prj_tasks.id` | không | Task được chờ |
| `created_by` | FK → `users.id` | không | |
| `created_at` | timestamp | | |

| Index | Cột | Loại |
|---|---|---|
| `prj_dep_pair_uq` | `task_id`, `depends_on_task_id` | unique |
| `prj_dep_project_idx` | `project_id` | index |
| `prj_dep_on_idx` | `depends_on_task_id` | index |

Quy tắc ở service: không tự phụ thuộc; hai task cùng dự án; không vòng — gom cạnh của dự án + cạnh mới, gọi `App\Training\DependencyGraph::inspect()`, có vòng thì chặn lưu; khóa dòng dự án trước khi kiểm tra để hai người thêm cùng lúc không lọt vòng.

#### Trạng thái `status` — [chờ xác nhận – MF-03]

Theo mục 4 `REQUIREMENTS.md`: `todo` (Chờ làm) → `in_progress` (Đang làm) → `review` (Chờ kiểm tra) → `done` (Hoàn tất); `blocked` (Bị chặn, không tính là xong — AC-03). MF-02 tạo task với `todo`; đổi `status` sau đó thuộc MF-03, tăng `version` và ghi lịch sử.

### Liên quan luồng khác

| Luồng | MF-02 giả định | Cần xác nhận |
|---|---|---|
| MF-01 | `prj_projects.id` bigint; `prj_project_members(project_id, user_id, role)`; có hàm kiểm tra quyền và hàm audit dùng chung; `prj_projects.status` dạng chuỗi | Kiểu ID, vai trò, tên hàm quyền/audit; giá trị trạng thái dự án "còn hoạt động"; cách đánh dấu task chia sẻ cho cộng tác viên ngoài |
| MF-03 | `status`, `version` nằm ở `prj_tasks`; MF-03 đổi `status`; bảng lịch sử của MF-03 trỏ `prj_tasks.id` | Ranh giới này; lịch sử đổi hạn/ước lượng/người nhận lưu ở bảng MF-03 hay bảng riêng của MF-02 |
| MF-04 | Sở hữu bảng mốc, `id` bigint; dùng `is_required` khi nghiệm thu (RQ-CORE-04) | Tên bảng, kiểu ID; MF-01 bước 3 "khai báo mốc chính" có dùng chung bảng này không; việc bắt buộc đánh dấu ở task hay theo checklist của mốc |
| MF-05 | Việc còn mở = `plan_state = published` và `status ≠ done`, có `is_required` | Cần thêm trường nào |
| MF-07 | Cần lịch task, phụ thuộc và lịch sử đổi hạn/ước lượng | Thời điểm chốt dữ liệu (cutoff), trường cần lấy |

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
