
<div class="all-pages-main-section1-div1">
    <div class="all-pages-main-section1-div1-div1">
        <div class="all-pages-main-section1-div1-div1-div">
            <img src="#" alt="Img">
        </div>
        <h2 class="all-pages-main-section1-div1-div1--h2">DashBoard Abogados</h2>
    </div>

    <div class="all-pages-main-section1-div1-div2">
        <a href="./../../../public/pages/private/dashboard.php" class="all-pages-main-section1-div1-div2-a">
            <div class="all-pages-main-section1-div1-div2-a-div">
                <div class="all-pages-main-section1-div1-div2-a-div-div">
                    <img src="#" alt="img">
                </div>
                <p class="all-pages-main-section1-div1-div2-a-div--p">DashBoard</p>
            </div>
        </a>
        <a href="./../../../public/pages/private/clientes.php" class="all-pages-main-section1-div1-div2-a">
            <div class="all-pages-main-section1-div1-div2-a-div">
                <div class="all-pages-main-section1-div1-div2-a-div-div">
                    <img src="#" alt="img">
                </div>
                <p class="all-pages-main-section1-div1-div2-a-div--p">Clientes</p>
            </div>
        </a>
        <a href="../../../public/pages/private/tareas.php" class="all-pages-main-section1-div1-div2-a">
            <div class="all-pages-main-section1-div1-div2-a-div">
                <div class="all-pages-main-section1-div1-div2-a-div-div">
                    <img src="#" alt="img">
                </div>
                <p class="all-pages-main-section1-div1-div2-a-div--p">Tareas</p>
            </div>
        </a>
        <a href="../../../public/pages/private/perfil-abogado.php" class="all-pages-main-section1-div1-div2-a">
            <div class="all-pages-main-section1-div1-div2-a-div">
                <div class="all-pages-main-section1-div1-div2-a-div-div">
                    <img src="#" alt="img">
                </div>
                <p class="all-pages-main-section1-div1-div2-a-div--p">Perfil Personal</p>
            </div>
        </a>
    </div>
</div>
<div class="all-pages-main-section1-div2">
    <div class="all-pages-main-section1-div2-div">
        <p class="all-pages-main-section1-div2-div--p1"><?php echo "{$objetoAbogado->getNombre()} {$objetoAbogado->getApellidos()}"; ?></p>
        <p class="all-pages-main-section1-div2-div--p2"><?php echo "{$objetoAbogado->getCorreo()}"; ?></p>
    </div>
    <a href="/agenda-lex/private/controlador/logout.php">
        <img src="#" alt="Salir"> <!-- Cerrar la sesión al pinchar en la imagen -->
    </a>    
    
</div>