{{-- MF-04: nội dung nghiệm thu, dùng cho trang Mốc bàn giao và tab Nghiệm thu --}}
@php
    // Dữ liệu giả, sau này thay bằng dữ liệu từ database
    $statuses = [
        'planned'   => ['Dự kiến', 'prj-draft'],
        'submitted' => ['Đề nghị nghiệm thu', 'prj-active'],
        'accepted'  => ['Chấp nhận', 'prj-completed'],
    ];

    $milestones = [
        ['name' => 'Giao thiết kế giao diện', 'due' => '10/01/2027', 'reviewer' => 'Quản lý A', 'status' => 'accepted'],
        ['name' => 'Giao trang đặt bánh', 'due' => '24/01/2027', 'reviewer' => 'Quản lý A', 'status' => 'submitted'],
        ['name' => 'Bàn giao toàn bộ website', 'due' => '30/03/2027', 'reviewer' => 'Quản lý A', 'status' => 'planned'],
    ];
@endphp

<div class="prj-card">
    <div class="prj-table-wrap">
        <table class="prj-table">
            <thead>
                <tr>
                    <th scope="col">Mốc</th>
                    <th scope="col">Hạn</th>
                    <th scope="col">Người duyệt</th>
                    <th scope="col">Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($milestones as $milestone)
                    <tr>
                        <td><strong>{{ $milestone['name'] }}</strong></td>
                        <td>{{ $milestone['due'] }}</td>
                        <td>{{ $milestone['reviewer'] }}</td>
                        <td>
                            <span class="prj-badge {{ $statuses[$milestone['status']][1] }}">
                                {{ $statuses[$milestone['status']][0] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="prj-card" style="margin-top: 20px;">
    <h3 class="prj-card-title">Duyệt mốc: Giao trang đặt bánh</h3>
    <p class="prj-card-description">Minh chứng: anh-chup-man-hinh.png (phiên bản 1)</p>

    <p><label><input type="checkbox"> Khách chọn được bánh và số lượng</label></p>
    <p><label><input type="checkbox"> Có nút thanh toán</label></p>

    <div class="prj-form-group">
        <label for="return-reason">Lý do trả lại</label>
        <textarea id="return-reason" class="prj-input" rows="3"></textarea>
    </div>

    <div class="prj-actions" style="margin-top: 12px;">
        <button type="button" class="prj-btn prj-btn-success" disabled>Chấp nhận</button>
        <button type="button" class="prj-btn prj-btn-danger" disabled>Trả lại</button>
    </div>
</div>
