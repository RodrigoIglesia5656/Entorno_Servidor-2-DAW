<h2>Subir un archivo (máximo 2 MB)</h2>
<form action="subir.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="MAX_FILE_SIZE" value="2097152"> <!-- 2MB en bytes -->
<label for="archivo">Selecciona un archivo:</label>
<input type="file" name="archivo" id="archivo" accept=".jpg, .jpeg, .png, .gif">
<input type="submit" value="Subir archivo">
</form>