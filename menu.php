<style>
    .navbar {
        background-color: #2c3e50;
        padding: 10px 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        margin-bottom: 20px;
    }

    .navbar ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }

    .navbar li {
        margin: 0 5px;
    }

    .navbar a {
        display: block;
        color: white;
        text-decoration: none;
        padding: 10px 15px;
        border-radius: 5px;
        transition: background 0.3s ease;
        font-family: Arial, sans-serif;
        font-size: 14px;
    }

    .navbar a:hover {
        background-color: #3498db;
    }
    .navbar a[href="logout.php"] {
        background-color: #e74c3c;
    }

    .navbar a[href="logout.php"]:hover {
        background-color: #c0392b;
    }
</style>

<nav class="navbar">
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="add_category.php">Add Category</a></li>
        <li><a href="view_categories.php">View Categories</a></li>
        <li><a href="add_news.php">Add News</a></li>
        <li><a href="view_news.php">View All News</a></li>
        <li><a href="view_deleted_news.php">View Deleted News</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>