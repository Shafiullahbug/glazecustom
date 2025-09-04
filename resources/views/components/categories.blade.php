<div class="container py-5">
    <div class="d-flex justify-content-center align-items-center mb-4">
        <a class="text-decoration-none text-black me-3" href="#" id="scroll-left">
            <i class="fas fa-chevron-left"></i>
        </a>
        <h2 class="text-center mb-0">Popular categories</h2>
        <a class="text-decoration-none text-black ms-3" href="#" id="scroll-right">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <div class="overflow-auto scroll-snap-x" id="category-carousel">
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                <a href="#" class="card bg-dark text-white border-0 shadow-sm category-card">
                    <img src="images/cat-1.jpg" class="card-img category-img" alt="Motorcycle Helmets">
                    <div class="card-img-overlay d-flex flex-column justify-content-center p-3">
                        <h5 class="card-title fw-bold">Motorcycle Helmets</h5>
                        <p class="mb-0 text-white underline-text smaller-p-text">SHOP NOW →</p>
                    </div>
                </a>
            </div>
            
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                <a href="#" class="card bg-dark text-white border-0 shadow-sm category-card">
                    <img src="images/cat-2.jpg" class="card-img category-img" alt="Leather Jackets">
                    <div class="card-img-overlay d-flex flex-column justify-content-center p-3">
                        <h5 class="card-title fw-bold">Leather Jackets</h5>
                        <p class="mb-0 text-white underline-text smaller-p-text">SHOP NOW →</p>
                    </div>
                </a>
            </div>
            
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                <a href="#" class="card bg-dark text-white border-0 shadow-sm category-card">
                    <img src="images/cat-3.jpg" class="card-img category-img" alt="Riding Pants">
                    <div class="card-img-overlay d-flex flex-column justify-content-center p-3">
                        <h5 class="card-title fw-bold">Riding Pants</h5>
                        <p class="mb-0 text-white underline-text smaller-p-text">SHOP NOW →</p>
                    </div>
                </a>
            </div>
            
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                <a href="#" class="card bg-dark text-white border-0 shadow-sm category-card">
                    <img src="images/cat-4.jpg" class="card-img category-img" alt="Summer Gloves">
                    <div class="card-img-overlay d-flex flex-column justify-content-center p-3">
                        <h5 class="card-title fw-bold">Summer Gloves</h5>
                        <p class="mb-0 text-white underline-text smaller-p-text">SHOP NOW →</p>
                    </div>
                </a>
            </div>
            
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                <a href="#" class="card bg-dark text-white border-0 shadow-sm category-card">
                    <img src="images/cat-5.jpg" class="card-img category-img" alt="Touring Boots">
                    <div class="card-img-overlay d-flex flex-column justify-content-center p-3">
                        <h5 class="card-title fw-bold">Touring Boots</h5>
                        <p class="mb-0 text-white underline-text smaller-p-text">SHOP NOW →</p>
                    </div>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                <a href="#" class="card bg-dark text-white border-0 shadow-sm category-card">
                    <img src="images/cat-6.jpg" class="card-img category-img" alt="Motorcycle Accessories">
                    <div class="card-img-overlay d-flex flex-column justify-content-center p-3">
                        <h5 class="card-title fw-bold">Accessories</h5>
                        <p class="mb-0 text-white underline-text smaller-p-text">SHOP NOW →</p>
                    </div>
                </a>
            </div>
            
              <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-3">
                <a href="#" class="card bg-dark text-white border-0 shadow-sm category-card">
                    <img src="images/cat-7.jpg" class="card-img category-img" alt="Motorcycle Accessories">
                    <div class="card-img-overlay d-flex flex-column justify-content-center p-3">
                        <h5 class="card-title fw-bold">Accessories</h5>
                        <p class="mb-0 text-white underline-text smaller-p-text">SHOP NOW →</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>


<script>
    const carousel = document.getElementById('category-carousel');
    const scrollLeftBtn = document.getElementById('scroll-left');
    const scrollRightBtn = document.getElementById('scroll-right');

    const scrollAmount = 300; // Adjust this value to change how much it scrolls

    scrollLeftBtn.addEventListener('click', (e) => {
        e.preventDefault();
        carousel.scrollBy({
            left: -scrollAmount,
            behavior: 'smooth'
        });
    });

    scrollRightBtn.addEventListener('click', (e) => {
        e.preventDefault();
        carousel.scrollBy({
            left: scrollAmount,
            behavior: 'smooth'
        });
    });
</script>