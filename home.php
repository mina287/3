<?php 
include 'head.php'; 
include 'navbar.php'; 
?>

<div class="p-5 mb-4 bg-dark text-white rounded-3 shadow text-center position-relative">
    <div class="container-fluid py-5">
        <h1 class="display-4 fw-bold text-warning">Welcome to La Bella Trattoria</h1>
        <p class="col-md-8 fs-4 mx-auto text-light">Experience the authentic taste of Italy with our traditional recipes made from fresh, high-quality ingredients.</p>
        <a href="menu.php" class="btn btn-warning btn-lg fw-bold mt-3">View Our Full Menu</a>
    </div>
</div>

<h3 class="text-center mb-4 text-dark fw-bold">⭐ Featured Dishes</h3>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title text-danger fw-bold">Wood-Fired Margherita Pizza</h5>
                <p class="card-text">San Marzano tomatoes, fresh mozzarella, fresh basil, and extra virgin olive oil.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title text-danger fw-bold">Classic Fettuccine Alfredo</h5>
                <p class="card-text">Rich and creamy sauce made with pure butter, heavy cream, and genuine Parmigiano-Reggiano.</p>
            </div>
        </div>
    </div>
</div>

<?php 
include 'footer.php'; 
?>
