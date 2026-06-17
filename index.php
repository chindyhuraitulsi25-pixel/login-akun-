<?php
session_start();

$conn = mysqli_connect("localhost","root","","kampus");

if(!$conn){
    die("Koneksi gagal : " . mysqli_connect_error());
}

// Auto-create tabel kalau belum ada
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS students (
    id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(100),
    major VARCHAR(100),
    class VARCHAR(50)
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS lecturer (
    id VARCHAR(50) PRIMARY KEY,
    name VARCHAR(100),
    department VARCHAR(100),
    subject VARCHAR(100)
)");

$message = "";

/* LOGOUT */
if(isset($_GET['logout'])){
    session_destroy();
    header("Location:index.php");
    exit;
}

/* REGISTER */
if(isset($_POST['register'])){
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");

    if(mysqli_num_rows($cek) > 0){
        $message = "ID sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO users(id,password) VALUES('$id','$password')");
        $message = "Registrasi berhasil, silakan login.";
    }
}

/* LOGIN */
if(isset($_POST['login'])){
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");

    if(mysqli_num_rows($query) > 0){
        $user = mysqli_fetch_assoc($query);
        if(password_verify($password, $user['password'])){
            $_SESSION['login'] = true;
            $_SESSION['id'] = $id;
            header("Location:index.php");
            exit;
        }
    }
    $message = "ID atau Password salah!";
}

/* HALAMAN LOGIN */
if(!isset($_SESSION['login'])){
?>
<!DOCTYPE html>
<html>
<head>
<title>StudentHub Login</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg, #f8c8e8 0%, #e8b4f8 50%, #c084fc 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.box {
    width: 380px;
    background: white;
    padding: 40px 35px;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(168, 85, 247, 0.3);
}

.logo {
    text-align: center;
    margin-bottom: 25px;
}

.logo h2 {
    font-size: 28px;
    font-weight: 700;
    background: linear-gradient(135deg, #a855f7, #ec4899);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.logo p {
    color: #aaa;
    font-size: 13px;
    margin-top: 4px;
}

.input-group {
    position: relative;
    margin: 12px 0;
}

.input-group input {
    width: 100%;
    padding: 12px 18px;
    border: 2px solid #f0d6ff;
    border-radius: 12px;
    font-size: 14px;
    font-family: 'Poppins', Arial, sans-serif;
    outline: none;
    transition: all 0.3s;
    color: #555;
}

.input-group input:focus {
    border-color: #a855f7;
    box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.15);
}

.input-group input::placeholder {
    color: #ccc;
}

.btn-login {
    width: 100%;
    padding: 13px;
    margin-top: 10px;
    background: linear-gradient(135deg, #a855f7, #ec4899);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    font-family: 'Poppins', Arial, sans-serif;
    cursor: pointer;
    transition: all 0.3s;
    letter-spacing: 0.5px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(168, 85, 247, 0.4);
}

.btn-register {
    width: 100%;
    padding: 13px;
    margin-top: 10px;
    background: white;
    color: #a855f7;
    border: 2px solid #a855f7;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    font-family: 'Poppins', Arial, sans-serif;
    cursor: pointer;
    transition: all 0.3s;
    letter-spacing: 0.5px;
}

.btn-register:hover {
    background: #fdf4ff;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(168, 85, 247, 0.2);
}

.msg {
    background: #fff0f5;
    color: #e05c8a;
    padding: 10px 15px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 15px;
    border-left: 4px solid #ec4899;
    display: <?php echo $message ? 'block' : 'none'; ?>;
}

.divider {
    text-align: center;
    color: #ddd;
    font-size: 13px;
    margin: 5px 0;
}
</style>
</head>
<body>

<div class="box">
    <div class="logo">
        <h2>✦ StudentHub ✦</h2>
        <p>Sistem Informasi Kampus</p>
    </div>

    <div class="msg"><?php echo $message; ?></div>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="id" placeholder="👤  Masukkan ID" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="🔒  Masukkan Password" required>
        </div>
        <button type="submit" name="login" class="btn-login">🚀 LOGIN</button>
        <div class="divider">— atau —</div>
        <button type="submit" name="register" class="btn-register">✨ REGISTRASI</button>
    </form>
</div>

</body>
</html>
<?php
exit;
}

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'mahasiswa';
?>

<!DOCTYPE html>
<html>
<head>
<title>StudentHub</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Poppins', Arial, sans-serif;
    background: #fdf4ff;
    min-height: 100vh;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(135deg, #a855f7, #ec4899);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 20px rgba(168, 85, 247, 0.3);
}

.navbar h2 {
    color: white;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: 0.5px;
}

.navbar .user-info {
    color: rgba(255,255,255,0.9);
    font-size: 14px;
}

.navbar .user-info span {
    font-weight: 600;
    color: #fde68a;
}

.btn-logout {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 8px 18px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    border: 2px solid rgba(255,255,255,0.4);
    transition: all 0.3s;
    margin-left: 15px;
}

.btn-logout:hover {
    background: white;
    color: #a855f7;
}

.navbar-right {
    display: flex;
    align-items: center;
}

/* CONTAINER */
.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 20px;
}

/* TAB */
.tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 0;
}

.tab {
    padding: 12px 30px;
    background: #e9d5ff;
    border-radius: 12px 12px 0 0;
    text-decoration: none;
    color: #7e22ce;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s;
}

.tab:hover {
    background: #d8b4fe;
}

.tab.active {
    background: linear-gradient(135deg, #a855f7, #ec4899);
    color: white;
    box-shadow: 0 -4px 15px rgba(168, 85, 247, 0.3);
}

/* TAB CONTENT */
.tab-content {
    background: white;
    border-radius: 0 12px 12px 12px;
    padding: 25px;
    box-shadow: 0 8px 30px rgba(168, 85, 247, 0.1);
}

.tab-content h3 {
    color: #7e22ce;
    font-size: 18px;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0d6ff;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 5px;
}

thead tr {
    background: linear-gradient(135deg, #a855f7, #ec4899);
}

thead th {
    padding: 13px 15px;
    text-align: left;
    color: white;
    font-size: 13px;
    font-weight: 600;
    text-transform: capitalize;
    letter-spacing: 0.5px;
}

tbody tr {
    border-bottom: 1px solid #fce7f3;
    transition: background 0.2s;
}

tbody tr:hover {
    background: #fdf4ff;
}

tbody td {
    padding: 12px 15px;
    font-size: 14px;
    color: #555;
}

tbody tr:nth-child(even) {
    background: #fdf4ff;
}

tbody tr:nth-child(even):hover {
    background: #f5e6ff;
}

.empty {
    text-align: center;
    color: #c084fc;
    font-style: italic;
    padding: 30px;
    font-size: 14px;
}

.badge {
    display: inline-block;
    background: linear-gradient(135deg, #f0d6ff, #fce7f3);
    color: #a855f7;
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>✦ StudentHub</h2>
    <div class="navbar-right">
        <div class="user-info">
            Halo, <span><?php echo $_SESSION['id']; ?></span> 👋
        </div>
        <a href="?logout=1" class="btn-logout">🚪 Logout</a>
    </div>
</div>

<!-- CONTAINER -->
<div class="container">

    <!-- TAB MENU -->
    <div class="tabs">
        <a href="?tab=mahasiswa" class="tab <?php echo $tab=='mahasiswa' ? 'active' : ''; ?>">
            🎓 Data Mahasiswa
        </a>
        <a href="?tab=dosen" class="tab <?php echo $tab=='dosen' ? 'active' : ''; ?>">
            👨‍🏫 Data Dosen
        </a>
    </div>

    <div class="tab-content">

    <?php if($tab == 'mahasiswa'): ?>

        <h3>🎓 Data Mahasiswa</h3>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM students");
        if($result && mysqli_num_rows($result) > 0){
            $fields = mysqli_fetch_fields($result);
            echo "<table><thead><tr>";
            foreach($fields as $field){
                echo "<th>" . htmlspecialchars($field->name) . "</th>";
            }
            echo "</tr></thead><tbody>";
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                foreach($row as $value){
                    echo "<td>" . htmlspecialchars($value) . "</td>";
                }
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p class='empty'>✨ Belum ada data mahasiswa.</p>";
        }
        ?>

    <?php elseif($tab == 'dosen'): ?>

        <h3>👨‍🏫 Data Dosen</h3>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM lecturer");
        if($result && mysqli_num_rows($result) > 0){
            $fields = mysqli_fetch_fields($result);
            echo "<table><thead><tr>";
            foreach($fields as $field){
                echo "<th>" . htmlspecialchars($field->name) . "</th>";
            }
            echo "</tr></thead><tbody>";
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                foreach($row as $value){
                    echo "<td>" . htmlspecialchars($value) . "</td>";
                }
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p class='empty'>✨ Belum ada data dosen.</p>";
        }
        ?>

    <?php endif; ?>

    </div>

</div>

</body>
</html>