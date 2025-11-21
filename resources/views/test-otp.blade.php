<!DOCTYPE html>
<html>
<head>
    <title>Test OTP</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Test OTP Debug</h1>
    
    <form id="testForm">
        <label>Email:</label>
        <input type="email" id="email" required>
        <button type="button" onclick="testOtp()">Test OTP</button>
    </form>
    
    <div id="result"></div>
    
    <script>
        function testOtp() {
            const email = document.getElementById('email').value;
            const formData = new FormData();
            formData.append('email', email);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            
            fetch('/debug-otp', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Status:', response.status);
                return response.json().then(data => ({
                    status: response.status,
                    data: data
                }));
            })
            .then(result => {
                document.getElementById('result').innerHTML = 
                    '<h3>Response:</h3><pre>' + JSON.stringify(result, null, 2) + '</pre>';
            })
            .catch(error => {
                document.getElementById('result').innerHTML = 
                    '<h3>Error:</h3><pre>' + error.message + '</pre>';
            });
        }
    </script>
</body>
</html>