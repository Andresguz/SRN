<!DOCTYPE html>
<html>
<head>
    <title>Seed Database</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            text-align: center;
            margin-top: 50px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
            margin: 10px;
            cursor: pointer;
            border: none;
        }
        .btn:hover {
            background-color: #45a049;
        }
        .message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 4px;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Seed Database</h1>
        <p>Click the button below to populate the database with sample tasks.</p>
        <button id="seedBtn" class="btn">Seed Database</button>
        <div id="message" class="message"></div>
    </div>

    <script>
        document.getElementById('seedBtn').addEventListener('click', function() {
            const messageDiv = document.getElementById('message');
            messageDiv.className = 'message';
            messageDiv.textContent = 'Seeding database, please wait...';
            
            fetch('/seed/run')
                .then(response => response.text())
                .then(data => {
                    messageDiv.className = 'message success';
                    messageDiv.textContent = 'Database seeded successfully! ' + data;
                    
                    // Redirect to the main app after a short delay
                    setTimeout(() => {
                        window.location.href = '/';
                    }, 2000);
                })
                .catch(error => {
                    messageDiv.className = 'message error';
                    messageDiv.textContent = 'Error seeding database: ' + error.message;
                });
        });
    </script>
</body>
</html>
