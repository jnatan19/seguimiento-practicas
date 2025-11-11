<form action="/preinscripcion" method="post">
    <input type="hidden" name="id_colegio" value="<?= $_GET['colegio'] ?>">
    <input type="hidden" name="id_medio" value="<?= $_GET['medio'] ?>">
    <input type="submit" id="btn" style="display:none">
    <?php 
        $_SESSION['colegioUltimate'] =$_GET['colegio'];
        $_SESSION['medioUltimate'] =$_GET['medio'];
    ?>
    <script>
        document.getElementById("btn").click();
    </script>
</form>