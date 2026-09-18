<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập Google</title>
</head>

<body>

<script>

const params = new URLSearchParams(window.location.search);

const token = params.get('token');

if (!token) {
    window.location.href = '/login';
} else {

    localStorage.setItem('token', token);

    // Lấy thông tin user từ API
    fetch('/api/me', {
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {

        if (data.data) {
            localStorage.setItem(
                'user',
                JSON.stringify(data.data)
            );
        }

        window.location.href = '/';

    })
    .catch(() => {
        localStorage.removeItem('token');
        window.location.href = '/login';
    });
}

</script>

</body>
</html>