<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
// Database connection
$servername = "localhost";
$username = "root";
$password = "user";
$dbname = "dev";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all columns for all records
$sql = "SELECT * FROM dev.user";
$result = $conn->query($sql);
$profiles = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Convert absolute file path to web path for image
        if (isset($row['image']) && strpos($row['image'], $_SERVER['DOCUMENT_ROOT']) === 0) {
            $row['image'] = str_replace($_SERVER['DOCUMENT_ROOT'], '', $row['image']);
        }
        $profiles[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <style>
        *{
            margin: 0;
            padding: 0;
        }
        .header {
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 0 2rem;
            height: 4.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header .logo {
            font-size: 1.7rem;
            font-weight: bold;
            color: #0077cc;
            letter-spacing: 1px;
        }
        .header .nav {
            display: flex;
            gap: 2rem;
        }
        .header .nav a {
            color: #333;
            text-decoration: none;
            font-size: 1.08rem;
            font-weight: 500;
            transition: color 0.2s;
            position: relative;
        }
        .header .nav a::after {
            content: '';
            display: block;
            width: 0;
            height: 2px;
            background: #0077cc;
            transition: width .2s;
            position: absolute;
            bottom: -4px;
            left: 0;
        }
        .header .nav a:hover {
            color: #0077cc;
        }
        .header .nav a:hover::after {
            width: 100%;
        }
        .header .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #eee;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
        }
        .profiles {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            position: static;
            margin-top: 6.5rem;
            margin-left: auto;
            margin-right: auto;
            width: 90vw;
            max-width: 1200px;
        }
        .profile-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 1rem;
            overflow: hidden;
            text-align: center;
            transition: transform 0.3s;
        }
        .profile-card:hover {
            transform: scale(1.05);
        }
        .profile-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 1rem;
            margin-bottom: 0.5rem;
        }
        .profile-info {
            text-align: center;
        }
        .profile-info h3 {
            margin: 0.2rem 0 0.1rem 0;
            font-size: 1.1rem;
        }
        .profile-info p {
            margin: 0;
            font-size: 0.95rem;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">SocializeMe</div>
        <div class="nav">
            <a href="#">Home</a>
            <a href="#">Friends</a>
            <a href="#">Messages</a>
            <a href="#">Profile</a>
        </div>
        <img src="profile_pic1.jpg" alt="User Avatar" class="user-avatar">
    </div>
    <div class="profiles">
        <?php if (count($profiles) > 0): ?>
            <?php foreach($profiles as $i => $profile): ?>
                <?php
                $imagePath = $profile['profile_url'] ?? 'default.jpg';
                //$imagePath = str_replace('\\', '/', $imagePath);
                $imagePath = preg_replace('/^[A-Za-z]:/', '', $imagePath);
                if (strpos($imagePath, $_SERVER['DOCUMENT_ROOT']) === 0) {
                    $imagePath = substr($imagePath, strlen($_SERVER['DOCUMENT_ROOT']));
                }
                // Only prepend / if not already present and not a full URL
                // if ($imagePath && $imagePath[0] !== '/' && !preg_match('/^https?:\/\//i', $imagePath)) {
                //     $imagePath = '/' . $imagePath;
                // }
                ?>
                <div class="profile-card">
                    <?php if($i === 0): ?>
                        <a href="profile.html">
                            <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Profile Picture">
                        </a>
                    <?php else: ?>
                        <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Profile Picture">
                    <?php endif; ?>
                    <div class="profile-info">
                        <h3><?php echo htmlspecialchars($profile['name'] ?? ''); ?></h3>
                        <p><?php echo htmlspecialchars($profile['profession'] ?? ''); ?></p>
                        <?php 
                        // Display all other columns except profile_url, name, profession
                        foreach($profile as $key => $value) {
                            if (!in_array($key, ['profile_url', 'name', 'profession'])) {
                                echo '<div style="font-size:0.9rem;color:#888;">' . htmlspecialchars($key) . ': ' . htmlspecialchars($value) . '</div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align:center; color:#888;">No profiles found.</div>
        <?php endif; ?>
    </div>
   
</body>
</html>