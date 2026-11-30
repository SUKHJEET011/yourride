
<?php
if (session_status() === PHP_SESSION_NONE) {

    session_start();
}

?>
<style>

.navbar {
    background: rgba(0, 0, 0, 0.9);
    backdrop-filter: blur(10px);
}
.navbar-brand {
    font-size: 1.5rem;
}
.nav-link {
    position: relative;
    margin-right: 10px;
}
.nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    bottom: 0;
    left: 0;
    background: #00ffcc;
    transition: 0.4s;
}
.nav-link:hover::after {
    width: 100%;
}
.nav-link:hover {
    color: #00ffcc !important;
}
</style>


<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container-fluid">

<a class="navbar-brand fw-bold" href="main_page.php">YourRide</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarSupportedContent">

<ul class="navbar-nav me-auto mb-2 mb-lg-0">

<li class="nav-item">
<a class="nav-link" href="main_page.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="view_bookings.php">Bookings</a>
</li>

<li class="nav-item">
<a class="nav-link" href="form.php">Book Cab</a>
</li>

<li class="nav-item">
<a class="nav-link" href="add_car.php">Add Car</a>
</li>

<li class="nav-item">
<a class="nav-link" href="about.php">About Us</a>
</li>

</ul>

<?php if (isset($_SESSION['user'])): ?>
<a href="logout.php" class="btn btn-danger">Logout</a>
<?php else: ?>
<a href="login.php" class="btn btn-success">Login</a>
<?php endif; ?>

</div>
</div>
</nav>
