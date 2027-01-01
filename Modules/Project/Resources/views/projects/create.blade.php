@extends('project::layouts.app')

@section('title', 'Tạo dự án')

@section('page-title', 'Tạo dự án mới')

@section('description', 'Thiết lập thông tin ban đầu cho dự án.')

@section('breadcrumbs')

    <span>/</span>

    <a href="{{ route('modules.project.projects.index') }}">
        Danh sách dự án
    </a>

    <span>/</span>

    <span>Tạo dự án</span>

@endsection

@section('content')

    <form method="POST"
          action="{{ route('modules.project.projects.store') }}">

        @csrf

        <input type="hidden"
               name="idempotency_key"
               value="{{ old('idempotency_key', $idempotencyKey) }}">

        <div class="prj-card">

            <div class="prj-toolbar">

                <div>

                    <h2 class="prj-card-title">
                        Thông tin cơ bản
                    </h2>

                    <p class="prj-card-description">
                        Các trường có dấu * là bắt buộc.
                    </p>

                </div>

                <span class="prj-badge prj-draft">
                    Nháp
                </span>

            </div>

            <div class="prj-form-grid">

                {{-- Mã dự án --}}

                <div class="prj-form-group">

                    <label for="code" class="prj-label">

                        Mã dự án

                        <span class="prj-required">*</span>

                    </label>

                    <input type="text"
                           id="code"
                           name="code"
                           class="prj-input"
                           placeholder="VD: PRJ-001"
                           maxlength="50"
                           value="{{ old('code') }}"
                           required>

                    @error('code')
                        <span class="prj-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- Tên dự án --}}

                <div class="prj-form-group">

                    <label for="name" class="prj-label">

                        Tên dự án

                        <span class="prj-required">*</span>

                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           class="prj-input"
                           placeholder="Nhập tên dự án"
                           maxlength="255"
                           value="{{ old('name') }}"
                           required>

                    @error('name')
                        <span class="prj-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- Mục tiêu --}}

                <div class="prj-form-group prj-form-full">

                    <label for="objective" class="prj-label">
                        Mục tiêu dự án
                    </label>

                    <textarea id="objective"
                              name="objective"
                              class="prj-input"
                              maxlength="5000"
                              placeholder="Mô tả mục tiêu cần đạt được...">{{ old('objective') }}</textarea>

                </div>

                {{-- Phạm vi --}}

                <div class="prj-form-group prj-form-full">

                    <label for="scope" class="prj-label">
                        Phạm vi công việc
                    </label>

                    <textarea id="scope"
                              name="scope"
                              class="prj-input"
                              maxlength="5000"
                              placeholder="Mô tả phạm vi thực hiện dự án...">{{ old('scope') }}</textarea>

                </div>

            </div>

        </div>

        {{-- Thiết lập quản lý --}}

        <div class="prj-card">

            <div class="prj-toolbar">

                <div>

                    <h2 class="prj-card-title">
                        Thiết lập dự án
                    </h2>

                    <p class="prj-card-description">
                        Người chịu trách nhiệm và thời gian thực hiện.
                    </p>

                </div>

            </div>

            <div class="prj-form-grid">

                <div class="prj-form-group">

                    <label for="manager_id" class="prj-label">
                        Người chủ trì
                    </label>

                    <select id="manager_id"
                            name="manager_id"
                            class="prj-input">

                        <option value="">
                            Chưa phân công
                        </option>

                        @foreach($managers as $manager)

                            <option value="{{ $manager->id }}"
                                @selected((string) old('manager_id') === (string) $manager->id)>

                                {{ $manager->name }}

                                @if($manager->id === auth()->id())
                                    (Tôi)
                                @endif

                            </option>

                        @endforeach

                    </select>

                    @error('manager_id')
                        <span class="prj-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <div class="prj-form-group">

                    <label for="visibility" class="prj-label">
                        Phạm vi truy cập
                    </label>

                    <input type="text"
                           id="visibility"
                           class="prj-input"
                           value="Riêng tư"
                           disabled>

                </div>

                <div class="prj-form-group">

                    <label for="start_on" class="prj-label">
                        Ngày bắt đầu
                    </label>

                    <input type="date"
                           id="start_on"
                           name="start_on"
                           class="prj-input"
                           value="{{ old('start_on') }}">

                </div>

                <div class="prj-form-group">

                    <label for="due_on" class="prj-label">
                        Thời hạn
                    </label>

                    <input type="date"
                           id="due_on"
                           name="due_on"
                           class="prj-input"
                           value="{{ old('due_on') }}">

                    @error('due_on')
                        <span class="prj-field-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>

        </div>

        <div class="prj-alert prj-info"
             style="margin-top: 20px;">

            Dự án sẽ được lưu ở trạng thái nháp.
            Cần có người chủ trì và đủ thông tin bắt buộc
            trước khi bắt đầu thực hiện.

        </div>

        <div class="prj-actions"
             style="justify-content: flex-end;">

            <a href="{{ route('modules.project.projects.index') }}"
               class="prj-btn prj-btn-secondary">

                Hủy

            </a>

            <button type="submit" class="prj-btn">

                Lưu dự án nháp

            </button>

        </div>

    </form>

@endsection