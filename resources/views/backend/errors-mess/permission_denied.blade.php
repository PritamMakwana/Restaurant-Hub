<!DOCTYPE html>
<html>

<head>
    <title>Permission Denied</title>
</head>

<body>
    <script>
        alert("Access Restricted: Your current permissions do not allow this action. Please consult with your administrator if you require access.");
         if (window.history.length > 1) {
            window.history.back();
        } else {
            window.location.href = "{{ route('admin.dashboard') }}";
        }
    </script>
</body>

</html>