<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Yêu cầu phê duyệt nghỉ phép</title>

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

        .header {
            background: #2563eb;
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

        .btn-container {
            text-align: center;
            margin-top: 25px;
        }

        .btn-approve, .btn-reject {
            padding: 12px 20px;
            text-decoration: none;
            color: white;
            border-radius: 6px;
            font-size: 15px;
            margin: 5px;
            display: inline-block;
        }

        .btn-approve {
            background: #165aa3;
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

    <div class="header">
        Yêu Cầu Phê Duyệt Nghỉ Phép
    </div>

    <p>Xin chào <strong>{{ $approverName }}</strong>,</p>

    <p>Nhân viên dưới đây vừa gửi yêu cầu nghỉ phép và cần bạn phê duyệt:</p>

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

    <div class="btn-container">
        <a href="{{ $approveUrl }}" class="btn-approve" style="color: white;">Phê duyệt nghỉ phép</a>
    </div>

    <p>Nếu bạn có bất kỳ thắc mắc nào, vui lòng phản hồi lại hệ thống.</p>

    <div class="footer">
        Email này được gửi tự động từ hệ thống quản lý nghỉ phép.
        <br>Vui lòng không phản hồi trực tiếp email này.
    </div>

</div>

</body>
</html>
