## PRJ-MF-05 — Đóng dự án và tổng hợp kết quả

> Trạng thái: **đề xuất tuần 1, chưa chốt**. Chỗ ghi **[chờ xác nhận – MF-0x]** là phần của luồng khác, được đề xuất tạm để mục MF-05 hoàn chỉnh; người phụ trách luồng đó sửa lại cho khớp. Chỗ ghi **chưa xác nhận** là quyết định chưa có nguồn, chờ Leader/chủ nghiệp vụ chốt.

- **Mã thay đổi / người phụ trách:** PRJ-MF-05 / [điền tên người phụ trách MF-05].
- **FR, MF, AC liên quan:** PRJ-FR-05, PRJ-MF-05, PRJ-AC-05, PRJ-RQ-CORE-05.
- **Phần mềm tham khảo:**
  - Odoo 18 — [Project profitability](https://www.odoo.com/documentation/18.0/applications/services/project/project_management/project_profitability.html): đối chiếu giờ công, chi phí, hóa đơn của dự án. `REQUIREMENTS.md` gán nguồn này cho PRJ-MF-05.
- **Phần giữ nguyên từ nguồn / requirements:**
  - Luồng 5 bước: rà việc và mốc còn mở → đối chiếu giờ công, chi phí, hóa đơn → ghi phần chuyển giao hoặc ngoại lệ được duyệt → chốt báo cáo kết quả → đóng dự án và chuyển dữ liệu sang lưu trữ — MF-05.
  - Còn việc bắt buộc: chặn đóng hoặc chuyển giao có duyệt — MF-05 nhánh ngoại lệ.
  - Cần mở lại: lưu lý do và người thực hiện — MF-05 nhánh ngoại lệ.
  - Sau đóng, lịch sử vẫn xem được, không phát sinh giờ mới trái quyền — PRJ-AC-05.
  - Đóng không xóa giờ công, chi phí, hóa đơn; báo cáo truy về nguồn; dự án đóng vẫn drill-down được; phát sinh mới bị chặn hoặc mở lại có lý do — PRJ-RQ-CORE-05.
  - Dự án kết thúc có kết quả và phần tồn được công khai — PRJ-FR-05, hậu điều kiện MF-05.
  - Hoàn tất dự án không xóa giờ công, tài liệu và chi phí đã phát sinh — `REQUIREMENTS.md` mục 5 quy tắc 3.
  - Trạng thái dự án Nháp → Đang thực hiện → Tạm dừng → Hoàn tất/Hủy; chuyển trạng thái đã xác nhận kiểm tra phiên bản hồ sơ; nhánh hủy/điều chỉnh giữ lý do và liên kết bản gốc — `REQUIREMENTS.md` mục 4.
  - Việc bắt buộc (`is_required`) làm căn cứ "còn việc bắt buộc" — PRJ-RQ-CORE-04, đã có ở `prj_tasks` của MF-02.
  - Lưu người thao tác, thời điểm, trạng thái trước/sau và lý do cho hành động nhạy cảm — `REQUIREMENTS.md` mục 8 "Truy vết".
  - Trao đổi liên phân hệ có mã hồ sơ nguồn, mã yêu cầu/sự kiện, phiên bản; bên nhận chống xử lý trùng; kết quả chưa xác nhận từ hệ thống ngoài không tự xem là thành công; phân hệ phụ thuộc tắt hoặc lỗi thì hiển thị lý do và giữ hồ sơ ở trạng thái đối soát được — `REQUIREMENTS.md` mục 7.
  - Tạo báo cáo vượt thời gian phản hồi thông thường chạy nền, theo dõi được chờ/đang chạy/hoàn tất/thất bại — `REQUIREMENTS.md` mục 8 "Tác vụ dài".
  - Kiểm tra phân quyền khi xuất báo cáo; đối chiếu tiến độ tổng với công việc và mốc đã chấp nhận — `REQUIREMENTS.md` mục 8 "Kiểm tra riêng của phân hệ".
  - Tiền tố tên bảng `prj_` — `CUSTOMIZATION_GUIDE.md` §7 mục 5.
- **Cần chủ nghiệp vụ xác nhận (chưa có nguồn):**
  - Ai được đóng dự án và ai được duyệt chuyển giao/ngoại lệ (đề xuất: Quản lý dự án đóng; người duyệt ngoại lệ là người có quyền cao hơn Quản lý dự án, cần chốt).
  - Đóng được từ trạng thái nào: chỉ "Đang thực hiện" hay cả "Tạm dừng" (đề xuất: chỉ "Đang thực hiện").
  - Task **không bắt buộc** còn mở có chặn đóng không (đề xuất: không chặn, ghi vào phần tồn).
  - Mở lại: chuyển về trạng thái nào, ai được mở, có giới hạn số lần hoặc thời hạn không. Mục 4 không liệt kê đường chuyển Hoàn tất → Đang thực hiện nên cần chốt (đề xuất: về "Đang thực hiện", Quản lý dự án mở, bắt buộc lý do).
  - Dự án "Hủy" có đi qua luồng MF-05 không, hay chỉ "Hoàn tất" (đề xuất: MF-05 chỉ xử lý Hoàn tất).
  - "Phần tồn được công khai" cho ai xem: thành viên, người nghiệm thu, cộng tác viên ngoài (đề xuất: thành viên và người nghiệm thu; cộng tác viên ngoài chỉ thấy phần được chia sẻ — PRJ-RQ-CORE-01).
  - Quy tắc tính tiến độ tổng (`REQUIREMENTS.md` mục 9 yêu cầu chốt), vì báo cáo kết quả hiển thị con số này.
  - Đơn vị tiền tệ, làm tròn, và phân hệ nguồn của "chi phí" (requirements chỉ nêu "chi phí", chưa nói rõ phân hệ).
  - Quy tắc lưu trữ: giữ bao lâu, ai được truy cập sau khi lưu trữ.
- **Phạm vi đợt này (tuần 1):** chỉ liệt kê điều kiện đóng/mở lại, dữ liệu cần từ các luồng, chốt truy vấn việc còn mở với MF-02, và đề xuất bảng `prj_project_closures`, `prj_closure_items`, `prj_closure_lines`. Chưa có migration, model, route, giao diện (tuần 2–3).
- **Route, method, request/response:** chưa thiết kế (tuần 2). Dự kiến có: kiểm tra điều kiện đóng (chỉ đọc, trả danh sách việc chặn), đóng dự án, mở lại, xem và xuất báo cáo kết quả.
- **Vai trò, permission:** `access Project` cấp module; cấp bản ghi dùng hàm kiểm tra quyền dùng chung của MF-01 **[chờ xác nhận – MF-01]**. Chỉ Quản lý dự án đóng và mở lại; xem báo cáo theo quyền thành viên; xuất báo cáo kiểm tra quyền lại ở máy chủ và lọc dữ liệu theo quyền người xuất (không tin quyền lưu sẵn trong snapshot). Cộng tác viên ngoài không thấy dữ liệu ngoài phần được chia sẻ.
- **Bảng dữ liệu:** xem mục [Bảng đề xuất (MF-05)](#bảng-đề-xuất-mf-05). Dữ liệu gốc của ba bảng này thuộc MF-05; MF-05 chỉ **đọc** dữ liệu của MF-01, 02, 03, 04 và các phân hệ ngoài, không sửa.
- **Migration:** chưa viết. Khi viết: Schema Builder, không ENUM / SQL riêng của từng DB, tên index ngắn tiền tố `prj_`, chạy được MySQL / PostgreSQL / SQL Server; migration nạp qua provider của MF-01.
- **Service, idempotency:**
  - `close(project_id, expected_version, idempotency_key)` chạy trong một transaction: khóa dòng dự án (`lockForUpdate`), **kiểm tra lại** việc còn mở và các điều kiện sau khi đã khóa (tránh task mới chen vào giữa lúc kiểm tra và lúc đóng), kiểm tra `version` dự án (lệch → 409), tạo bản ghi đóng, đổi trạng thái dự án qua hàm của MF-01.
  - Gửi trùng `idempotency_key` trả lại đúng kết quả lần đầu, không tạo thêm bản ghi đóng.
  - Tạo báo cáo chạy nền; chỉ dispatch job sau khi transaction commit (`->afterCommit()`, theo mẫu `CUSTOMIZATION_GUIDE.md`); job chạy lại không tạo trùng dòng báo cáo.
  - Mỗi thao tác đóng, mở lại, duyệt chuyển giao ghi audit qua hàm audit dùng chung của MF-01 **[chờ xác nhận – MF-01]**: người thao tác, thời điểm, giá trị trước/sau, lý do; không ghi nguyên payload.
  - Các luồng ghi vào dự án (MF-02 tạo task, ghi giờ ở Timesheets) phải kiểm tra trạng thái dự án và dùng cùng khóa dòng dự án, nếu không thì đóng và ghi mới có thể chạy song song **[chờ xác nhận – MF-02, Timesheets]**.
- **Config/env mới:** không.
- **Phụ thuộc / hợp đồng tích hợp:** xem mục [Điều kiện đóng và mở lại](#điều-kiện-đóng-và-mở-lại), [Dữ liệu cần từ các luồng](#dữ-liệu-cần-từ-các-luồng) và [Liên quan luồng khác](#liên-quan-luồng-khác-mf-05).
- **Kiểm tra ánh xạ AC (dự kiến tuần 3):**
  - Còn task bắt buộc mở, không có chuyển giao được duyệt → đóng bị chặn và trả danh sách việc cùng nguyên nhân.
  - Có chuyển giao được duyệt → đóng được, phần tồn hiện trong báo cáo.
  - Sau đóng, ghi giờ mới bị từ chối; lịch sử, giờ công, chi phí, hóa đơn không bị xóa.
  - Từ báo cáo kết quả mở được từng dòng giờ, chi phí, hóa đơn nguồn (drill-down).
  - Hai người đóng cùng lúc → chỉ một thành công, người kia nhận 409.
  - Gửi trùng `idempotency_key` không tạo thêm bản ghi đóng.
  - Mở lại thiếu lý do bị từ chối; có lý do thì ghi người, thời điểm và giữ nguyên bản ghi đóng cũ.
  - Hệ thống ngoài tắt hoặc lỗi → hồ sơ ở trạng thái đối soát, hiện lý do, không tự coi là thành công.
  - Xuất báo cáo bởi người không có quyền bị từ chối, kể cả khi mở thẳng URL.
- **Triển khai, smoke test, khôi phục:** chưa có.
- **AI:** MF-05 không có chức năng AI riêng. Dữ liệu kết quả khi đóng dự án có thể là nguồn nhãn cho MF-07; xem mục [Phối hợp với nhóm MF-07](#phối-hợp-với-nhóm-mf-07).
- **Người review / Leader tích hợp / PR:** Leader. Nơi push nhánh và mở PR theo hướng dẫn của Leader.

### Điều kiện đóng và mở lại

#### Điều kiện đóng dự án

| # | Điều kiện | Kết quả nếu không đạt | Nguồn dữ liệu | Căn cứ |
|---|---|---|---|---|
| 1 | Dự án ở trạng thái "Đang thực hiện" | Chặn | `prj_projects.status` **[chờ xác nhận – MF-01]** | MF-05 tiền điều kiện; đề xuất, **chưa xác nhận** việc cho đóng từ "Tạm dừng" |
| 2 | Không còn task bắt buộc mở (`plan_state = published`, `is_required = true`, `status ≠ done`), trừ task nằm trong chuyển giao được duyệt | Chặn | `prj_tasks` (MF-02) | MF-05 ngoại lệ "còn việc bắt buộc"; PRJ-RQ-CORE-04 |
| 3 | Task bị chặn (`blocked`) tính là còn mở; liệt kê kèm nguyên nhân vướng mắc | Chặn nếu bắt buộc, ghi phần tồn nếu không | `prj_tasks` + bảng vướng mắc (MF-03) | `REQUIREMENTS.md` mục 5 quy tắc 2; PRJ-AC-03 |
| 4 | Task không bắt buộc còn mở | Không chặn; ghi vào phần tồn | `prj_tasks` | **Chưa xác nhận** |
| 5 | Mọi mốc ở trạng thái "Chấp nhận", hoặc nằm trong ngoại lệ được duyệt; không còn mốc "Đề nghị nghiệm thu" chưa có kết quả | Chặn | bảng mốc (MF-04) **[chờ xác nhận – MF-04]** | MF-05 bước 1; PRJ-RQ-CORE-04 |
| 6 | Giờ công đã đối chiếu: không còn giờ chờ duyệt | Chặn | Timesheets **[chờ xác nhận – Timesheets]** | MF-05 bước 2; `REQUIREMENTS.md` mục 7 "giờ thực tế đã duyệt" |
| 7 | Chi phí và hóa đơn đã đối chiếu; mốc đủ điều kiện thu phí đã chuyển sang Invoicing và được xác nhận | Chặn, hoặc giữ ở trạng thái đối soát nếu hệ thống ngoài chưa xác nhận | Invoicing và nguồn chi phí **[chờ xác nhận]** | MF-05 bước 2; `REQUIREMENTS.md` mục 7 |
| 8 | Mọi phần tồn và ngoại lệ đã có người duyệt và lý do | Chặn | `prj_closure_items` (MF-05) | MF-05 bước 3 |
| 9 | Báo cáo kết quả đã chốt trước khi đổi trạng thái dự án | Chặn | `prj_project_closures` (MF-05) | MF-05 bước 4 |
| 10 | Người đóng có quyền Quản lý dự án; `version` dự án khớp lúc bấm đóng | 403 / 409 | hàm quyền MF-01 | `REQUIREMENTS.md` mục 3 và 4 |

Kiểm tra điều kiện là thao tác chỉ đọc, trả toàn bộ danh sách điều kiện chưa đạt (không dừng ở lỗi đầu tiên) để người dùng biết còn thiếu gì. Khi đóng thật, kiểm tra lại một lần trong transaction.

#### Điều kiện mở lại dự án

| # | Điều kiện | Căn cứ |
|---|---|---|
| 1 | Dự án đang "Hoàn tất" | Đề xuất |
| 2 | Người mở lại có quyền Quản lý dự án; việc có cần duyệt thêm hay không: **chưa xác nhận** | Đề xuất |
| 3 | Bắt buộc nhập lý do; lưu người thực hiện và thời điểm | MF-05 nhánh "Cần mở lại" |
| 4 | Giữ nguyên bản ghi đóng và báo cáo cũ, liên kết tới lần mở lại; lần đóng sau tạo bản ghi mới (`closure_no` + 1) | `REQUIREMENTS.md` mục 4 "liên kết bản gốc" |
| 5 | Trạng thái sau khi mở lại: "Đang thực hiện" | Đề xuất, **chưa xác nhận** |
| 6 | Sau khi mở lại mới cho phát sinh giờ và task mới; hóa đơn đã phát hành không tự bị hủy | PRJ-AC-05; đề xuất |
| 7 | Kiểm tra `version` dự án, gửi trùng yêu cầu không mở lại hai lần | `REQUIREMENTS.md` mục 4 và 8 |

```mermaid
stateDiagram-v2
    [*] --> DangThucHien: MF-01 đưa vào thực hiện
    DangThucHien --> TamDung
    TamDung --> DangThucHien
    DangThucHien --> HoanTat: Đóng (MF-05), đủ điều kiện hoặc có ngoại lệ được duyệt
    HoanTat --> DangThucHien: Mở lại (MF-05), bắt buộc lý do
    HoanTat --> [*]: Lưu trữ, xem lịch sử, không phát sinh giờ mới
```

Đường "Tạm dừng → Hoàn tất" và "Hoàn tất → Đang thực hiện" là đề xuất, chưa có trong `REQUIREMENTS.md` mục 4.

### Dữ liệu cần từ các luồng

| Luồng | Dữ liệu MF-05 cần đọc | Dùng để | Trạng thái |
|---|---|---|---|
| MF-01 | `prj_projects`: `id`, `status`, `version`, người chủ trì; `prj_project_members` (vai trò); hàm kiểm tra quyền; hàm audit; hàm đổi trạng thái dự án | Kiểm tra quyền, đổi trạng thái, ghi vết | **[chờ xác nhận – MF-01]** |
| MF-02 | `prj_tasks`: `id`, `code`, `title`, `parent_id`, `assignee_id`, `due_on`, `is_required`, `plan_state`, `status`, `version`; truy vấn việc còn mở dùng chung | Điều kiện 2, 3, 4; danh sách phần tồn | Đang chốt với MF-02, xem mục dưới |
| MF-03 | Bảng vướng mắc: nguyên nhân, người xử lý, trạng thái; lịch sử đổi `status` (thời điểm hoàn tất từng task); quy tắc tính tiến độ tổng; liên kết giờ công | Điều kiện 3, báo cáo, nhãn cho MF-07 | **[chờ xác nhận – MF-03]** |
| MF-04 | Bảng mốc: `id`, `project_id`, trạng thái, kết quả nghiệm thu, phiên bản tài liệu đã duyệt, danh sách task bắt buộc của mốc, phần đủ điều kiện thu phí | Điều kiện 5, 7; mục "mốc đã chấp nhận" trong báo cáo | **[chờ xác nhận – MF-04]** |
| Timesheets (ngoài) | Giờ thực tế **đã duyệt** theo dự án và task, giờ đang chờ duyệt; mã hồ sơ nguồn và phiên bản; cách Timesheets từ chối ghi giờ khi dự án đã đóng | Điều kiện 6; tổng giờ; PRJ-AC-05 | **[chờ xác nhận – Timesheets]** |
| Chi phí (ngoài) | Chi phí gắn dự án; mã hồ sơ nguồn và phiên bản | Điều kiện 7; tổng chi phí | Phân hệ nguồn **chưa xác nhận** |
| Invoicing (ngoài) | Hóa đơn gắn dự án hoặc mốc, trạng thái, tiền | Điều kiện 7; đối soát | **[chờ xác nhận – Invoicing]** |
| Documents (ngoài) | Tài liệu liên kết dự án (chỉ để liệt kê trong báo cáo và lưu trữ) | Báo cáo, lưu trữ | **[chờ xác nhận – Documents]** |
| Planning (ngoài) | Nhu cầu nguồn lực và lịch đã bàn giao; có cần giải phóng nguồn lực khi đóng không | MF-05 bước 5 | **Chưa xác nhận** |

Với mọi nguồn ngoài, MF-05 lưu **mã hồ sơ nguồn + phiên bản** vào `prj_closure_lines` để báo cáo truy ngược được, và không sao chép dữ liệu nguồn làm bản gốc.

### Truy vấn việc còn mở (chốt với người phụ trách MF-02)

`prj_tasks` của MF-02 đã có cột `plan_state`, `status`, `is_required` và index `prj_task_project_status_idx` (`project_id`, `status`). MF-02 đã giả định: **việc còn mở = `plan_state = published` và `status ≠ done`, có `is_required`**. MF-05 đề nghị chốt như sau:

| Nội dung | Đề xuất của MF-05 | Cần MF-02 xác nhận |
|---|---|---|
| Điều kiện lọc | `project_id = :id AND plan_state = 'published' AND status <> 'done'` | Đúng chưa |
| Task `draft` | Không tính là việc còn mở, nhưng báo riêng số lượng task còn `draft` khi đóng | Có cho đóng khi còn `draft` không; task `draft` xóa được hay phải publish |
| Task `blocked` | Tính là còn mở | Đồng ý |
| Task hủy sau khi chốt kế hoạch | Chưa có trạng thái hủy cho công việc; cần cách đánh dấu để không coi là "còn mở" | Cách hủy task đã chốt (MF-02 đã ghi là điểm chưa xác nhận) |
| Task cha, task con | Tính từng task, không tự suy ra từ cha hoặc con | Task cha có `done` khi con chưa `done` không |
| Task có người nhận đã rời dự án | Vẫn tính là còn mở, hiển thị người nhận cũ | Cách xử lý khi gỡ thành viên (MF-02 ghi là chưa xác nhận) |
| Cột trả về | `id`, `code`, `title`, `parent_id`, `assignee_id`, `due_on`, `status`, `is_required`, `version` | Có cần thêm cột nào |
| Nơi đặt truy vấn | **Một hàm dùng chung do MF-02 sở hữu** (service hoặc scope), để MF-04 (kiểm tra task bắt buộc), MF-05 (đóng) và MF-07 (snapshot) dùng cùng một định nghĩa, tránh lệch số | Đồng ý ai viết, ai gọi |
| Hiệu năng | Dùng index sẵn có; truy vấn có phân trang hoặc giới hạn khi số task lớn | Index đủ chưa |

Việc còn mở **bắt buộc** (`is_required = true`) quyết định chặn đóng; việc còn mở **không bắt buộc** chỉ đi vào phần tồn.

### Bảng đề xuất (MF-05)

Tất cả là đề xuất, tên và kiểu có thể đổi sau khi chốt với MF-01, 03, 04.

#### `prj_project_closures`

Mỗi lần đóng là một dòng; mở lại rồi đóng lần nữa tạo dòng mới.

| Cột | Kiểu | Null | Ghi chú |
|---|---|---|---|
| `id` | `id()` | | |
| `project_id` | FK → `prj_projects.id` | không | **[chờ xác nhận – MF-01]**; `restrict` khi xóa |
| `closure_no` | unsignedInteger | không | Lần đóng thứ mấy, bắt đầu từ 1 |
| `state` | string(16) | không | `closed` / `reopened`, mặc định `closed` |
| `report_state` | string(16) | không | `queued` / `running` / `done` / `failed` (tác vụ nền) |
| `total_minutes` | unsignedBigInteger | có | Tổng giờ đã duyệt, đơn vị phút, khớp đơn vị với `estimate_minutes` của MF-02 |
| `total_expense` | decimal(18,2) | có | Đơn vị tiền tệ **chưa xác nhận** |
| `total_invoiced` | decimal(18,2) | có | |
| `progress_percent` | decimal(5,2) | có | Theo quy tắc tiến độ tổng đã chốt **chưa xác nhận** |
| `outstanding_required` | unsignedInteger | không | Số việc bắt buộc còn mở lúc đóng (chỉ khác 0 khi có chuyển giao được duyệt) |
| `outstanding_optional` | unsignedInteger | không | Số việc không bắt buộc còn mở lúc đóng |
| `summary` | text | có | Nhận xét kết quả dự án |
| `closed_by` | FK → `users.id` | không | |
| `closed_at` | timestamp | không | |
| `reopened_by` | FK → `users.id` | có | |
| `reopened_at` | timestamp | có | |
| `reopen_reason` | text | có | Bắt buộc khi `reopened_at` có giá trị |
| `version` | unsignedInteger | không | Mặc định 1, mỗi lần sửa +1 |
| `idempotency_key` | uuid | không | Chống gửi trùng |
| `created_at`, `updated_at` | timestamps | | |

| Index | Cột | Loại |
|---|---|---|
| `prj_clo_no_uq` | `project_id`, `closure_no` | unique |
| `prj_clo_idem_uq` | `project_id`, `idempotency_key` | unique |
| `prj_clo_project_idx` | `project_id`, `state` | index |

Không xóa và không sửa số liệu của dòng đã `closed` (giữ lịch sử — PRJ-AC-05, PRJ-RQ-CORE-05); chỉ cập nhật cột mở lại và `state`.

#### `prj_closure_items`

Phần tồn và ngoại lệ được công khai trong báo cáo (việc còn mở, mốc chưa nghiệm thu, giờ hoặc chi phí chưa đối chiếu được).

| Cột | Kiểu | Null | Ghi chú |
|---|---|---|---|
| `id` | `id()` | | |
| `closure_id` | FK → `prj_project_closures.id` | không | |
| `item_type` | string(16) | không | `task` / `milestone` / `time` / `expense` / `invoice` |
| `item_id` | bigint | không | Id của hồ sơ nguồn |
| `item_version` | unsignedInteger | có | Phiên bản hồ sơ nguồn lúc đóng |
| `decision` | string(16) | không | `handover` (chuyển giao) / `exception` (ngoại lệ) / `carry_over` (phần tồn không bắt buộc) |
| `handover_to` | FK → `users.id` | có | Người nhận chuyển giao |
| `reason` | text | không | Lý do, bắt buộc |
| `approved_by` | FK → `users.id` | có | Bắt buộc với `handover` và `exception` |
| `approved_at` | timestamp | có | |
| `created_at` | timestamp | | |

| Index | Cột | Loại |
|---|---|---|
| `prj_cit_closure_idx` | `closure_id`, `decision` | index |
| `prj_cit_item_idx` | `item_type`, `item_id` | index |

#### `prj_closure_lines`

Các dòng đối chiếu của báo cáo, để drill-down từ tổng về hồ sơ nguồn (PRJ-RQ-CORE-05).

| Cột | Kiểu | Null | Ghi chú |
|---|---|---|---|
| `id` | `id()` | | |
| `closure_id` | FK → `prj_project_closures.id` | không | |
| `source_type` | string(16) | không | `timesheet` / `expense` / `invoice` / `milestone` / `task` |
| `source_ref` | string(64) | không | Mã hồ sơ nguồn |
| `source_version` | string(32) | có | Phiên bản hồ sơ nguồn |
| `quantity` | decimal(18,2) | có | Số phút hoặc số lượng |
| `amount` | decimal(18,2) | có | Số tiền |
| `reconcile_state` | string(16) | không | `confirmed` / `pending` / `failed`; chưa xác nhận từ hệ thống ngoài thì `pending`, không tính là thành công |
| `created_at` | timestamp | | |

| Index | Cột | Loại |
|---|---|---|
| `prj_cln_closure_idx` | `closure_id`, `source_type` | index |
| `prj_cln_source_uq` | `closure_id`, `source_type`, `source_ref` | unique |

`prj_cln_source_uq` giúp job tạo báo cáo chạy lại không sinh dòng trùng.

### Liên quan luồng khác (MF-05)

| Luồng | MF-05 giả định | Cần xác nhận |
|---|---|---|
| MF-01 | Có hàm kiểm tra quyền, hàm audit, hàm đổi trạng thái dự án (kiểm tra `version`); `prj_projects.id` bigint | Tên hàm; giá trị trạng thái "Hoàn tất"; MF-05 chỉ gọi hàm đổi trạng thái, không tự ghi `prj_projects` |
| MF-02 | Dùng chung một hàm truy vấn việc còn mở; `is_required`, `plan_state`, `status` như đã khai báo; khóa dòng dự án khi tạo task | Các điểm trong bảng truy vấn ở trên |
| MF-03 | Có lịch sử đổi `status` (biết task hoàn tất lúc nào) và bảng vướng mắc; có quy tắc tính tiến độ tổng | Tên bảng, trường; ranh giới tiến độ tổng thuộc MF-03 hay MF-05 |
| MF-04 | Mốc có trạng thái Chấp nhận/Trả lại và kết quả nghiệm thu; `milestone_id` ở `prj_tasks` nối FK được | Tên bảng, kiểu ID; mốc ngoại lệ được ghi thế nào |
| MF-07 | Nhận dữ liệu kết quả từ bản ghi đóng | Xem mục dưới |
| Timesheets, chi phí, Invoicing | Cung cấp dữ liệu đã duyệt kèm mã nguồn và phiên bản; từ chối ghi mới khi dự án đã đóng | Hợp đồng sự kiện, cách báo lỗi khi tắt hoặc timeout |

### Phối hợp với nhóm MF-07

MF-07 (rủi ro trễ tiến độ) cần dữ liệu có kết quả thật. Dự án đã đóng là nơi duy nhất có "kết quả" của từng task, nên MF-05 và MF-07 cần thống nhất bốn việc:

| Việc | Đề xuất để thảo luận | Ai quyết |
|---|---|---|
| **Nguồn dữ liệu** | Dữ liệu của hệ thống này không đủ 2.000 đối tượng nếu chỉ lấy từ dự án đã đóng; cần nguồn thật hoặc công khai khác, ghi rõ nguồn, giấy phép, số lượng, và không commit dữ liệu riêng vào Git | Nhóm MF-07, Leader |
| **Nhãn** | "Trễ" = task hoàn tất sau hạn **của kế hoạch gốc**. `due_on` của MF-02 có thể bị sửa sau khi chốt, nên cần lưu hạn gốc lúc `published` hoặc đọc từ lịch sử đổi hạn. Task chưa xong lúc đóng (chuyển giao) là chưa biết kết quả, **không** gán nhãn "không trễ" | MF-07 với MF-02, MF-03 |
| **Metric** | Theo `AI_REQUIREMENTS_STANDARD.md`: Macro-F1 ≥ 0,75, recall từng lớp ≥ 0,60, ECE ≤ 0,10, hơn baseline mạnh nhất ≥ 5 điểm phần trăm; chia tập theo thời gian và theo dự án | MF-07 |
| **Phần cứng** | Cấu hình máy train và máy chạy; job tạo báo cáo của MF-05 chạy chung queue nên không được tranh tài nguyên với job AI | Nhóm MF-07, Leader |

Việc MF-05 có thể cung cấp cho MF-07: thời điểm hoàn tất từng task (từ lịch sử MF-03), cờ task nằm trong chuyển giao, và snapshot cuối của dự án. Việc ghi thêm trường nào là **chưa xác nhận**, chờ nhóm MF-07 cho biết trường cần lấy.

### Sơ đồ (MF-05)

```mermaid
erDiagram
    prj_projects ||--o{ prj_project_closures : "project_id (MF-01)"
    users ||--o{ prj_project_closures : "closed_by / reopened_by"
    prj_project_closures ||--o{ prj_closure_items : "closure_id"
    prj_project_closures ||--o{ prj_closure_lines : "closure_id"
    prj_tasks ||--o{ prj_closure_items : "item_id khi item_type = task (MF-02)"
    prj_milestones ||--o{ prj_closure_items : "item_id khi item_type = milestone (MF-04)"
```

`prj_projects`, `prj_milestones` là tên tạm cho bảng của MF-01, MF-04. `prj_closure_lines` trỏ tới hồ sơ nguồn bằng mã (`source_ref`), không dùng khóa ngoại, vì dữ liệu nằm ở phân hệ ngoài.
