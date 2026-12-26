## PRJ-MF-03 — Theo dõi thực hiện và xử lý việc bị chặn

> Trạng thái: **đề xuất tuần 1, chưa chốt**, chưa có code. **[chờ xác nhận – MF-0x]** là chỗ cần luồng khác đồng ý; **chưa xác nhận** là quy tắc chưa có nguồn, chờ Leader/chủ nghiệp vụ chốt.

- **Mã thay đổi / người phụ trách:** PRJ-MF-03 / Phạm Công Kiên.
- **FR, MF, AC liên quan:** PRJ-FR-03, PRJ-MF-03, PRJ-AC-03, PRJ-RQ-CORE-03.
- **Phạm vi tuần 1:** đề xuất bảng `prj_task_updates` (cập nhật tiến độ), `prj_task_blockers` (vướng mắc), và `prj_task_plan_versions` (lịch sử kế hoạch, dùng chung với MF-02). Migration, model, route, giao diện làm từ tuần 2.
- **Phần mềm tham khảo:** Odoo 18, [Task dependencies](https://www.odoo.com/documentation/18.0/applications/services/project/tasks/task_dependencies.html) (nguồn `REQUIREMENTS.md` mục 11 gán cho MF-03).
  - Nguồn có nêu: task phụ thuộc ở trạng thái chờ và không chuyển sang "In Progress" được cho tới khi các task đứng trước là Approved, Cancelled hoặc Done.
  - Nguồn **không** nêu: vướng mắc nhập tay, lịch sử cập nhật, ghi giờ. Các phần này lấy căn cứ từ `REQUIREMENTS.md`.
- **Căn cứ trong `REQUIREMENTS.md`:**
  - Cập nhật trạng thái cùng minh chứng, ghi giờ hoặc liên kết Timesheets, đánh dấu vướng mắc và người xử lý: MF-03 bước 2–4.
  - Hai người sửa cùng version thì người sau nhận conflict; gỡ vướng mắc không tự hoàn thành task; giữ lịch sử: PRJ-RQ-CORE-03.
  - Task bị chặn không tính là đã xong: PRJ-AC-03.
  - Không đủ điều kiện chuyển bước thì hiển thị việc còn thiếu: MF-03 nhánh ngoại lệ.
  - Điều chỉnh phải giữ lý do và liên kết bản gốc: mục 4.

### Bảng đề xuất (MF-03)

Theo quy ước nhóm: tiền tố `prj_`, ID bigint, thời lượng là số nguyên phút, khóa ngoại `restrict` (không xóa dây chuyền lịch sử), không dùng ENUM.

`status` và `version` hiện tại của task vẫn nằm ở `prj_tasks` (MF-02), MF-03 không tạo bản sao.

#### `prj_task_updates`

Mỗi lần cập nhật là một dòng. **Chỉ thêm, không sửa, không xóa.**

| Cột | Kiểu | Null | Ghi chú |
|---|---|---|---|
| `id` | `id()` | | |
| `project_id` | FK → `prj_projects.id` | không | Server lấy từ task, không nhận từ client |
| `task_id` | FK → `prj_tasks.id` | không | |
| `task_version` | unsignedInteger | không | `version` của task **sau** lần cập nhật này |
| `from_status` | string(24) | không | |
| `to_status` | string(24) | không | Bằng `from_status` nếu chỉ ghi chú hoặc ghi giờ |
| `note` | text | có | Bắt buộc khi trả lại, mở lại task hoặc đính chính |
| `evidence_ref` | string(500) | có | Liên kết hoặc mã tài liệu minh chứng |
| `evidence_version` | string(32) | có | Phiên bản minh chứng |
| `minutes_spent` | unsignedInteger | có | Phút làm việc **tự khai**, chưa duyệt |
| `worked_on` | date | có | Ngày làm; bắt buộc khi có `minutes_spent` |
| `timesheet_ref` | string(64) | có | Mã dòng giờ bên Timesheets; để trống khi chưa tích hợp |
| `blocker_id` | FK → `prj_task_blockers.id` | có | Vướng mắc gây ra lần chuyển trạng thái này |
| `corrects_update_id` | FK → `prj_task_updates.id` | có | Dòng bị đính chính số giờ |
| `actor_id` | FK → `users.id` | không | Server lấy từ người đăng nhập |
| `idempotency_key` | uuid | không | Chống gửi trùng |
| `request_hash` | string(64) | không | Cùng key nhưng khác nội dung → 409 |
| `created_at` | timestamp | không | Giờ server; không có `updated_at` |

| Index | Cột | Loại |
|---|---|---|
| `prj_tup_version_uq` | `task_id`, `task_version` | unique |
| `prj_tup_idem_uq` | `project_id`, `idempotency_key` | unique |
| `prj_tup_task_time_idx` | `task_id`, `created_at` | index |
| `prj_tup_project_time_idx` | `project_id`, `created_at` | index |
| `prj_tup_corrects_idx` | `corrects_update_id` | index |

- `prj_tup_version_uq` là lớp chặn cuối ở database: hai request không thể cùng ghi một version.
- Nhập sai giờ thì thêm dòng mới có `corrects_update_id`, số giờ mới thay số cũ. Tổng giờ = tổng `minutes_spent` của các dòng chưa bị đính chính. Một dòng chỉ bị đính chính một lần, sai tiếp thì đính chính dòng mới nhất. Quy tắc này kiểm tra trong service khi đang khóa task; không dùng unique vì SQL Server chỉ cho một giá trị NULL trong unique index.

#### `prj_task_blockers`

Mỗi vướng mắc là một dòng. Một task có thể có nhiều vướng mắc cùng mở.

| Cột | Kiểu | Null | Ghi chú |
|---|---|---|---|
| `id` | `id()` | | |
| `project_id` | FK → `prj_projects.id` | không | Server lấy từ task |
| `task_id` | FK → `prj_tasks.id` | không | |
| `reason` | text | không | Nguyên nhân, luôn hiển thị cùng task |
| `owner_id` | FK → `users.id` | không | Người cần xử lý, phải là thành viên nội bộ active |
| `status` | string(16) | không | `open` / `resolved`, mặc định `open` |
| `raised_by` | FK → `users.id` | không | |
| `raised_at` | timestamp | không | |
| `resolved_by` | FK → `users.id` | có | |
| `resolved_at` | timestamp | có | |
| `resolution_note` | text | có | Cách xử lý; bắt buộc khi `resolved` |
| `version` | unsignedInteger | không | Mặc định 1, mỗi lần sửa +1 |
| `idempotency_key` | uuid | không | Chống gửi trùng khi tạo |
| `request_hash` | string(64) | không | Cùng key nhưng khác nội dung → 409 |
| `created_at`, `updated_at` | timestamps | | |

| Index | Cột | Loại |
|---|---|---|
| `prj_blk_idem_uq` | `project_id`, `idempotency_key` | unique |
| `prj_blk_task_idx` | `task_id`, `status` | index |
| `prj_blk_owner_idx` | `owner_id`, `status` | index |
| `prj_blk_project_idx` | `project_id`, `status` | index |

Không mở lại vướng mắc đã `resolved`; gặp lại thì tạo dòng mới. Task đang chờ task khác xong **không** tạo vướng mắc, nguyên nhân đọc từ `prj_task_dependencies`.

#### `prj_task_plan_versions` — [chờ xác nhận – MF-02]

Trả lời câu hỏi của MF-02 về nơi lưu lịch sử đổi hạn/ước lượng/người nhận: **đề xuất bảng riêng, MF-02 ghi, MF-05 và MF-07 đọc**. Bảng này cần vì `prj_tasks.due_on` có thể bị sửa. Không giữ hạn gốc thì không biết task có trễ so với kế hoạch ban đầu hay không.

| Cột | Kiểu | Null | Ghi chú |
|---|---|---|---|
| `id` | `id()` | | |
| `task_id` | FK → `prj_tasks.id` | không | |
| `plan_no` | unsignedInteger | không | 1 = kế hoạch gốc lúc `published`; mỗi lần đổi +1 |
| `task_version` | unsignedInteger | không | `version` của task sau khi đổi |
| `start_on`, `due_on` | date | có | |
| `estimate_minutes` | unsignedInteger | có | |
| `assignee_id` | FK → `users.id` | có | |
| `reason` | text | có | Bắt buộc từ `plan_no` = 2 |
| `changed_by` | FK → `users.id` | không | |
| `created_at` | timestamp | không | |

Unique `prj_tpv_no_uq` (`task_id`, `plan_no`); index `prj_tpv_time_idx` (`task_id`, `created_at`).

### Trạng thái công việc (MF-03)

Xác nhận với MF-02: dùng `todo`, `in_progress`, `review`, `done`, `blocked`, lưu ở `prj_tasks.status`. Chỉ task `published` mới được cập nhật tiến độ.

| Từ | Sang | Điều kiện |
|---|---|---|
| `todo` | `in_progress` | Các task đứng trước đã `done` (theo Odoo) |
| `in_progress` | `review` | Có minh chứng |
| `review` | `done` | Còn minh chứng, không còn vướng mắc mở, task đứng trước và task con đã `done` |
| `review` | `in_progress` | Trả lại, bắt buộc lý do |
| `done` | `in_progress` | Mở lại, bắt buộc lý do |
| `todo`, `in_progress`, `review` | `blocked` | Chỉ qua thao tác báo vướng mắc |
| `blocked` | Trạng thái trước khi bị chặn | Chỉ khi vướng mắc **cuối cùng** được gỡ; không bao giờ tự sang `done` |

Các đường khác bị từ chối và trả về **toàn bộ** điều kiện còn thiếu. Trạng thái trước khi bị chặn đọc từ dòng `prj_task_updates` gần nhất chuyển sang `blocked`.

```mermaid
stateDiagram-v2
    [*] --> todo
    todo --> in_progress
    in_progress --> review: có minh chứng
    review --> done: đủ điều kiện
    review --> in_progress: trả lại, có lý do
    done --> in_progress: mở lại, có lý do
    todo --> blocked: báo vướng mắc
    in_progress --> blocked: báo vướng mắc
    review --> blocked: báo vướng mắc
    blocked --> todo: gỡ hết, trước đó là todo
    blocked --> in_progress: gỡ hết, trước đó là in_progress
    blocked --> review: gỡ hết, trước đó là review
```

### Quy tắc ghi dữ liệu (MF-03)

1. Mọi thao tác chạy trong một transaction, khóa theo thứ tự **dự án → task → vướng mắc** (thứ tự khóa của MF-01).
2. Sau khi khóa: kiểm tra quyền, dự án đang `active`, rồi gửi trùng (`idempotency_key`), rồi `expected_version`. Lệch version → 409, yêu cầu tải bản mới.
3. Mỗi thao tác thành công (kể cả chỉ ghi giờ, báo hoặc gỡ vướng mắc) thêm một dòng `prj_task_updates` và tăng `prj_tasks.version` lên 1.
4. Gửi lại cùng key và cùng nội dung thì trả kết quả cũ, không ghi thêm.
5. Ghi audit qua `ProjectAudit::record()` của MF-01 trong cùng transaction. Audit dùng để truy vết, không thay lịch sử tiến độ.

Quyền đề xuất **[chờ xác nhận – MF-01]**:

| Thao tác | Chủ trì | Người nhận task | Người xử lý vướng mắc | Thành viên khác | External |
|---|---|---|---|---|---|
| Xem lịch sử, vướng mắc | Có | Có | Có | Có | Chỉ task được chia sẻ |
| Cập nhật trạng thái, ghi giờ, báo vướng mắc | Có | Có | Không | Không | Không |
| `review` → `done`, trả lại, mở lại | Có | Không | Không | Không | Không |
| Gỡ vướng mắc | Có | Không | Có | Không | Không |

### Liên quan luồng khác (MF-03)

| Luồng | MF-03 cung cấp | MF-03 cần |
|---|---|---|
| MF-01 | | Bổ sung quyền cấp task vào `ProjectAccess` theo bảng trên; hàm kiểm tra dự án còn ghi được |
| MF-02 | Xác nhận `status`, `version` ở `prj_tasks`; MF-03 là nơi duy nhất đổi `status` sau khi tạo | Đồng ý `prj_task_plan_versions`; hàm lấy các task đứng trước chưa xong; cách hủy task |
| MF-04 | `status = done` để kiểm tra việc bắt buộc; `done` **không** có nghĩa là mốc đã nghiệm thu | Có cho mở lại task `done` khi mốc đã `submitted`/`accepted` không (đề xuất: không). `evidence_ref` là minh chứng của task, tách với `prj_evidences` của mốc |
| MF-05 | Vướng mắc còn mở: `prj_task_blockers` có `status = open`. Lúc hoàn tất: `created_at` của dòng mới nhất có `from_status` khác `done` và `to_status = done`, chỉ khi task đang `done` | Khi đóng dự án phải khóa dòng dự án để không có cập nhật chen vào |
| Timesheets | `minutes_spent` là số tự khai | Giờ **đã duyệt** thuộc Timesheets. Chưa tích hợp thì ghi `pending`, MF-05 không được coi giờ tự khai là giờ đã duyệt |

### Dữ liệu cho MF-07

MF-07 dự đoán trễ tại một thời điểm chốt (cutoff), nên chỉ được thấy dữ liệu có trước thời điểm đó:

- Tiến độ, giờ: dòng `prj_task_updates` có `created_at` ≤ cutoff. Không lọc theo `worked_on` vì giờ có thể nhập bù sau. Đính chính sau cutoff không được áp vào.
- Vướng mắc đang mở lúc đó: `raised_at` ≤ cutoff và (`resolved_at` trống hoặc > cutoff).
- Kế hoạch lúc đó: dòng `prj_task_plan_versions` mới nhất có `created_at` ≤ cutoff.
- Nhãn trễ (đề xuất): hoàn tất sau `due_on` của `plan_no` = 1. Task chưa đủ thời gian quan sát là **chưa biết**, không gán "không trễ".

Dữ liệu của hệ thống chưa đủ mức sàn 2.000 đối tượng, cần chốt nguồn ở G0.

### Cần chốt (chưa xác nhận)

| # | Câu hỏi | Đề xuất |
|---|---|---|
| 1 | Cách tính tiến độ tổng (`REQUIREMENTS.md` mục 9) | Tổng `estimate_minutes` của task lá `done` / tổng của mọi task lá `published`. Task `blocked`, `review` tính 0. Có task thiếu ước lượng thì báo thiếu, không tự đoán |
| 2 | Ai xác nhận `review` → `done` | Chủ trì |
| 3 | Minh chứng có bắt buộc với mọi task không | Có |
| 4 | Gỡ hết vướng mắc thì về đâu | Trạng thái trước khi bị chặn |
| 5 | Người nhận hoặc người xử lý rời dự án | Giữ lịch sử, chủ trì phải chuyển người khác |
| 6 | Giới hạn số phút mỗi ngày | Theo quy định của Timesheets, MF-03 không tự đặt |

### Kiểm tra dự kiến (tuần 3)

| Tình huống | Kết quả mong đợi | Mã |
|---|---|---|
| Hai người cập nhật cùng `version` | Một thành công, một nhận 409 | RQ-CORE-03 |
| Gỡ vướng mắc cuối cùng | Task về trạng thái cũ, không phải `done` | RQ-CORE-03 |
| Còn một vướng mắc khác đang mở | Task vẫn `blocked` | AC-03 |
| Tính tiến độ khi có task `blocked` | Không tính là đã xong | AC-03 |
| Chuyển `done` khi thiếu minh chứng và task con chưa xong | Từ chối, liệt kê cả hai điều kiện | MF-03 |
| Gửi trùng cùng `idempotency_key` | Không tăng giờ, không thêm dòng | Mục 8 |
| Đính chính giờ | Tổng giờ dùng số mới, dòng cũ còn nguyên | Mục 4 |
| Người ngoài dự án mở thẳng URL | 403 hoặc 404 | AC-01 |
| Cập nhật khi dự án đã đóng | Từ chối | AC-05 |

- **Migration (tuần 2):** Schema Builder, nạp qua provider của MF-01. Thứ tự tạo: `prj_projects` → `prj_tasks` → `prj_task_blockers` → `prj_task_updates`. Khi rollback thì xóa ngược lại; chỉ rollback ở máy phát triển.
- **Queue, config/env mới:** không.
- **Triển khai, smoke test, khôi phục:** chưa có code nên chưa áp dụng; bỏ đề xuất thì xóa file này.
- **Người review / PR:** Leader.

### Sơ đồ (MF-03)

```mermaid
erDiagram
    prj_projects ||--o{ prj_task_updates : "project_id"
    prj_projects ||--o{ prj_task_blockers : "project_id"
    prj_tasks ||--o{ prj_task_updates : "task_id"
    prj_tasks ||--o{ prj_task_blockers : "task_id"
    prj_tasks ||--o{ prj_task_plan_versions : "task_id"
    prj_task_blockers |o--o{ prj_task_updates : "blocker_id"
    prj_task_updates |o--o{ prj_task_updates : "corrects_update_id"
    users ||--o{ prj_task_updates : "actor_id"
    users ||--o{ prj_task_blockers : "owner_id / raised_by / resolved_by"
    users ||--o{ prj_task_plan_versions : "assignee_id / changed_by"
```
