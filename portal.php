<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Dashboard</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", sans-serif;
        }

        body{
            background: linear-gradient(to right, rgba(0,0,0,0.7), rgba(48,48,48,0.7)),
            url('https://images.unsplash.com/photo-1529107386315-e1a2ed48a620');            
            background-size: cover;
            background-position: center;
            color: #fff;
        }

        header{
            background: rgba(0,0,0,0.7);
            padding: 15px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2{
            color: #00ffd0;
            font-weight: 600;
            letter-spacing: .5px;
        }

        nav ul{
            display: flex;
            list-style: none;
            gap: 35px;
        }

        nav ul li a{
            text-decoration: none;
            font-size: 15px;
            color: #fff;
            transition: .3s;
        }

        nav ul li a:hover{
            color: #00ffd0;
        }

        .container{
            width: 90%;
            margin: 50px auto;
        }

        .dashboard-section{
            text-align: center;
            margin-bottom: 40px;
        }

        .dashboard-section h1{
            font-size: 35px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .dashboard-section p{
            font-size: 16px;
            opacity: .8;
        }

        .card-box{
            display: grid;
            grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .card{
            background: rgba(255,255,255,0.12);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            transition: .3s;
            cursor: pointer;
        }

        .card:hover{
            background: rgba(0,255,212,0.2);
            transform: translateY(-5px);
        }

        .card h3{
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: 600;
            color: #00ffd0;
        }

        .card p{
            font-size: 14px;
            opacity: .9;
        }

        footer{
            padding: 20px;
            text-align: center;
            font-size: 14px;
            background: rgba(0,0,0,0.85);
            margin-top: 70px;
        }

        footer a {
            color: #00ffd0;
            text-decoration: none;
        }
    </style>

</head>

<body>

<header>
<a href="https://wcsltd.com.ng" class="h-8"><img src="https://static.readdy.ai/image/82c6820a3347ae2b6ddf9b25c3ea6456/464d23c3d19158d3ed914a085702dd30.png" alt="logo"></a>
</a>
    <nav>
        <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Profile</a></li>
            <li><a href="#">Transactions</a></li>
            <li><a href="#">Support</a></li>
            <li><a href="#">Logout</a></li>
        </ul>
    </nav>
</header>


<div class="container">

    <div class="dashboard-section">
        <h1>Welcome to Your Portal</h1>
        <p>Manage your account, view history, update profile and more easily from here.</p>
    </div>

    <div class="card-box">

        <div class="card">
            <h3>💳 Wallet Balance</h3>
            <p>Check your available balance securely.</p>
        </div>

        <div class="card">
            <h3>🧾 Payment History</h3>
            <p>Access all your past transactions instantly.</p>
        </div>

        <div class="card">
            <h3>📄 Documents</h3>
            <p>Download receipts, forms and verification documents.</p>
        </div>

        <div class="card">
            <h3>🧑 Profile Update</h3>
            <p>Change personal information and update records.</p>
        </div>

        <div class="card">
            <h3>🔐 Security Options</h3>
            <p>Manage password, 2FA, and login access.</p>
        </div>

        <div class="card">
            <h3>☎ Support Desk</h3>
            <p>Report issues or raise a support ticket.</p>
        </div>

    </div>

</div>


<footer>
    © 2025 Walpberry Consulting Services — All Rights Reserved |
    <a href="https://wcsltd.com.ng" target="_blank">Visit Website</a>
</footer>

</body>
</html>
