<?php
//Index principal HOME.
$basePath = "";
include 'includes/header.php';
include 'models/Tienda.php';
include 'config/database.php';
include 'models/Titulo.php';

?>        
<!-- Tiendas-->
        <section class="content-section bg-primary text-white text-center" id="about">
            <div class="container px-4 px-lg-5 text-center">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-10">
                        <span class="service-icon rounded-circle mx-auto mb-3"><i class="icon-pencil"></i></span>
                        <h2 class="text-secondary mb-0"><strong>Tiendas</strong></h2>
                      
                        <h3 class="mx-auto mb-5"> Visitanos, <em>aquí</em> estamos ubicados...</h3>
                
                        <a class="btn btn-dark btn-xl mb-5" href="<?= $basePath ?>views/tiendas/index.php">Ir a Tiendas</a>                        
                    </div>                    
                </div>
            </div>
                    <div>
                    <a class="btn btn-dark btn-xl text-faded" href="#portfolio">Más</a>
                    </div>
        </section>
       
        <!-- Portfolio-->
        <section class="callout" id="portfolio">
            <div class="container px-4 px-lg-5 text-center">
                <div class="content-section-heading text-center">                    
                    <h2 class="mx-auto mb-5">Portada de libros</h2>
                </div>
                <div class="row gx-0 mb-5">                
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="views/titulos/index.php">
                            <div class="caption">
                                <div class="caption-content">
                                    <div class="h2">The Busy Executive's Database Guide</div>
                                    <p class="mb-0">An overview of available database systems with emphasis on common business applications. Illustrated.</p>
                                </div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio-1.jpg" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="views/titulos/index.php">
                            <div class="caption">
                                <div class="caption-content">
                                    <div class="h2">Cooking with Computers: Surreptitious Balance Shee...</div>
                                    <p class="mb-0">Helpful hints on how to use your electronic resour...</p>
                                </div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio-2.jpg" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="views/titulos/index.php">
                            <div class="caption">
                                <div class="caption-content">
                                    <div class="h2">You Can Combat Computer Stress!</div>
                                    <p class="mb-0">The latest medical and psychological techniques fo...</p>
                                </div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio-3.jpg" alt="..." />
                        </a>
                    </div>
                    <div class="col-lg-6">
                        <a class="portfolio-item" href="views/titulos/index.php">
                            <div class="caption">
                                <div class="caption-content">
                                    <div class="h2">Straight Talk About Computers</div>
                                    <p class="mb-0">Annotated analysis of what computers can do for yo...</p>
                                </div>
                            </div>
                            <img class="img-fluid" src="assets/img/portfolio-4.jpg" alt="..." />
                        </a>
                    </div>
                </div>
                <a class="btn btn-primary btn-xl" href="#services">Más</a>          
            </div>           
        </section>
        <!-- Link para ir a libros-->
        <section class="content-section bg-primary text-white" id="services">
            <div class="container px-4 px-lg-5 text-center">
                <div class="row gx-4 gx-lg-5">                                       
                        <span class="service-icon rounded-circle mx-auto mb-3"><i class="icon-screen-smartphone"></i></span>
                        <h2 class="mb-4"><strong>Libros</strong></h2>
                    <div> 
                        <a class="btn btn-dark btn-xl text-faded mb-0" href="<?= $basePath ?>views/titulos/index.php">Ver más!</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map-->
        <div class="map">
            <iframe src="https://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=en&amp;geocode=&amp;q=Twitter,+Inc.,+Market+Street,+San+Francisco,+CA&amp;aq=0&amp;oq=twitter&amp;sll=28.659344,-81.187888&amp;sspn=0.128789,0.264187&amp;ie=UTF8&amp;hq=Twitter,+Inc.,+Market+Street,+San+Francisco,+CA&amp;t=m&amp;z=15&amp;iwloc=A&amp;output=embed"></iframe>
            <br />
            <small><a href="https://maps.google.com/maps?f=q&amp;source=embed&amp;hl=en&amp;geocode=&amp;q=Twitter,+Inc.,+Market+Street,+San+Francisco,+CA&amp;aq=0&amp;oq=twitter&amp;sll=28.659344,-81.187888&amp;sspn=0.128789,0.264187&amp;ie=UTF8&amp;hq=Twitter,+Inc.,+Market+Street,+San+Francisco,+CA&amp;t=m&amp;z=15&amp;iwloc=A"></a></small>
        </div>
<?php include 'includes/footer.php'; ?>