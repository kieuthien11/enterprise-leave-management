<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Nghỉ Phép</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.3/dist/sweetalert2.min.css
" rel="stylesheet">
    <!-- Bootstrap JS Bundle (includes Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.3/dist/sweetalert2.all.min.js"></script>


</head>
<body @class(['bg-gray-100', 'min-h-screen'])>

{{-- Sidebar --}}
@include('partials.sidebar')

{{-- Topbar --}}
@include('partials.topbar')

{{-- Main Content --}}
<main @class(['ml-64', 'p-6', 'pt-24'])>
    @yield('content')

    <button
        id="openChat"
        @class(['fixed', 'bottom-6', 'right-6', 'w-14', 'h-14', 'bg-blue-600', 'text-white', 'rounded-full', 'shadow-lg', 'hover:bg-blue-700'])
    >
        🤖
    </button>

    <div
    id="chatBox"
    @class(['hidden', 'fixed', 'bottom-24', 'right-6', 'w-96', 'bg-white', 'rounded-xl', 'shadow-2xl', 'border', 'overflow-hidden'])
>
    <!-- Header -->
    <div @class(['bg-blue-600', 'text-white', 'px-4', 'py-3', 'flex', 'justify-between'])>
        <div>
            <div @class(['font-semibold'])>Trợ lý nghỉ phép</div>
            <div @class(['text-xs', 'opacity-80'])>
                Hỗ trợ thông tin nghỉ phép
            </div>
        </div>

        <button id="closeChat">
            ✕
        </button>
    </div>

    <!-- HISTORY -->
    <div
        id="chatMessages"
        @class(['h-72', 'overflow-y-auto', 'p-4', 'space-y-3'])
    >
    </div>

    <!-- QUICK QUESTIONS -->
    <div
        id="quickQuestions"
        class="border-t bg-gray-50 p-3"
    >
        <p class="text-xs font-semibold text-gray-500 mb-2">
            Câu hỏi thường gặp
        </p>

        <div class="space-y-2">
            <button
                onclick="askQuickQuestion('Tôi còn bao nhiêu ngày phép?')"
                class="w-full text-left px-3 py-2 bg-white border rounded-lg text-sm hover:bg-blue-50"
            >
                📅 Tôi còn bao nhiêu ngày phép?
            </button>

            <button
                onclick="askQuickQuestion('Tôi đã sử dụng bao nhiêu ngày phép?')"
                class="w-full text-left px-3 py-2 bg-white border rounded-lg text-sm hover:bg-blue-50"
            >
                📊 Tôi đã sử dụng bao nhiêu ngày phép?
            </button>

            <button
                onclick="askQuickQuestion('Các đơn nghỉ phép của tôi đang ở trạng thái nào?')"
                class="w-full text-left px-3 py-2 bg-white border rounded-lg text-sm hover:bg-blue-50"
            >
                📋 Các đơn nghỉ phép của tôi đang ở trạng thái nào?
            </button>

            <button
                onclick="askQuickQuestion('Ai đang phê duyệt đơn nghỉ phép của tôi?')"
                class="w-full text-left px-3 py-2 bg-white border rounded-lg text-sm hover:bg-blue-50"
            >
                👤 Ai đang phê duyệt đơn của tôi?
            </button>

            <button
                onclick="askQuickQuestion('Quy trình xin nghỉ phép như thế nào?')"
                class="w-full text-left px-3 py-2 bg-white border rounded-lg text-sm hover:bg-blue-50"
            >
                ℹ️ Quy trình xin nghỉ phép?
            </button>
        </div>
    </div>

    <!-- INPUT -->
    <div @class(['border-t', 'p-3', 'flex', 'gap-2'])>
        <input
            id="chatInput"
            type="text"
            placeholder="Nhập câu hỏi..."
            @class(['flex-1', 'border', 'rounded-lg', 'px-3', 'py-2', 'text-sm', 'focus:outline-none', 'focus:ring-2', 'focus:ring-blue-500'])
        >

        <button
            id="sendChat"
            @class(['bg-blue-600', 'text-white', 'px-4', 'rounded-lg', 'hover:bg-blue-700'])
        >
            ➤
        </button>
    </div>
</div>
</div>
</main>

</body>
<script src="http://localhost:8000/js/menu-config.js"></script>
<script src="http://localhost:8000/js/menu.js"></script>
<script src="http://localhost:8000/js/chatbot.js"></script>
@yield('script')

</html>
