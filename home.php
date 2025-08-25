<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cake Heaven - Home</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .navbar {
            background: #ff6699;
            padding: 15px;
            color: white;
            display: flex;
            justify-content: space-between;
            border-radius: 10px;
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill,minmax(220px,1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card img {
            width: 100%;
            border-radius: 10px;
        }
        .card h3 {
            margin: 10px 0;
        }
        .logout-btn {
            background: #333;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
        }
        .logout-btn:hover {
            background: #222;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🍰 Cake Heaven</h2>
        <div>
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> |
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Our Cakes</h2>
        <div class="products">
            <div class="card">
                <img src="https://via.placeholder.com/200x150?text=Chocolate+Cake" alt="Chocolate Cake">
                <h3>Chocolate Cake</h3>
                <p>$20.00</p>
                <button>Add to Cart</button>
            </div>
            <div class="card">
                <img src="https://via.placeholder.com/200x150?text=Vanilla+Cake" alt="Vanilla Cake">
                <h3>Vanilla Cake</h3>
                <p>$18.00</p>
                <button>Add to Cart</button>
            </div>
            <div class="card">
                <img src="https://via.placeholder.com/200x150?text=Red+Velvet" alt="Red Velvet Cake">
                <h3>Red Velvet</h3>
                <p>$25.00</p>
                <button>Add to Cart</button>
            </div>
            <div class="card">
                <img src="https://via.placeholder.com/200x150?text=Cheesecake" alt="Cheesecake">
                <h3>Cheesecake</h3>
                <p>$22.00</p>
                <button>Add to Cart</button>
            </div>
        </div>
    </div>
</body>
</html>
