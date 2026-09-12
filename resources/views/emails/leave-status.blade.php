<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết Quả Đơn Nghỉ Phép</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 0;
        }

        .email-container {
            background: #ffffff;
            width: 100%;
            max-width: 600px;
            margin: 30px auto;
            border-radius: 10px;
            padding: 25px;
            border: 1px solid #e5e7eb;
        }

        .header-approved {
            background: #16a34a;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 8px 8px 0 0;
            font-size: 20px;
            font-weight: bold;
        }

        .header-rejected {
            background: #dc2626;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 8px 8px 0 0;
            font-size: 20px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        td {
            padding: 10px 5px;
            font-size: 15px;
        }

        .label {
            font-weight: bold;
            width: 35%;
            color: #374151;
        }

        .value {
            color: #111827;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }
    </style>
</head>

<body>

<div class="email-container">

    {{-- Header: Approved hoặc Rejected --}}
    @if ($status === 'approved')
        <div class="header-approved">
            ✔ Đơn Nghỉ Phép Đã Được Phê Duyệt
        </div>
    @else
        <div class="header-rejected">
            ✖ Đơn Nghỉ Phép Bị Từ Chối
        </div>
    @endif

    <p>Xin chào <strong>{{ $employeeName }}</strong>,</p>

    @if ($status === 'approved')
        <p>Đơn xin nghỉ phép của bạn đã được <strong>phê duyệt</strong> bởi: <strong>{{ $approverName }}</strong></p> 
    @else
        <p>Đơn xin nghỉ phép của bạn đã bị <strong>từ chối</strong> bởi: <strong>{{ $approverName }}</strong></p> 
    @endif

    <table>
        <tr>
            <td class="label">Nhân viên:</td>
            <td class="value">{{ $employeeName }}</td>
        </tr>
        <tr>
            <td class="label">Chức vụ:</td>
            <td class="value">{{ $employeePosition }}</td>
        </tr>
        <tr>
            <td class="label">Loại nghỉ phép:</td>
            <td class="value">{{ $leaveType }}</td>
        </tr>
        <tr>
            <td class="label">Ngày bắt đầu:</td>
            <td class="value">{{ $startDate }}</td>
        </tr>
        <tr>
            <td class="label">Ngày kết thúc:</td>
            <td class="value">{{ $endDate }}</td>
        </tr>
        <tr>
            <td class="label">Số ngày:</td>
            <td class="value">{{ $totalDays }} ngày</td>
        </tr>
        <tr>
            <td class="label">Lý do:</td>
            <td class="value">{{ $reason }}</td>
        </tr>
    </table>

    @if ($status === 'approved')
        <p>Bạn vui lòng kiểm tra lại lịch làm việc của đội nhóm.
            Chúc bạn có thời gian nghỉ ngơi thoải mái! 🌿</p>
    @else
        <p>Nếu bạn cần bổ sung thông tin hoặc gửi lại yêu cầu, vui lòng liên hệ quản lý trực tiếp.</p>
    @endif

    <div class="footer">
        Email này được gửi tự động từ hệ thống quản lý nghỉ phép.<br>
        Vui lòng không phản hồi trực tiếp email này.
    </div>

</div>

</body>
</html>
