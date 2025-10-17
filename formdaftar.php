<html>
<head>
    <title>
        Form Daftar Pengguna
    </title>
    <link rel="stylesheet" href="css/styleformdaftar.css">
</head>
<body>
    <div class="popup">
       <img src="./asset/Logo.png" alt="logo" id="logo" >
        <form method = "POST" action ="daftar.php" class="formdaftaruser"> 
            <table align="center">
                <tr>
                    <td> <input type = "text" name = "username" placeholder = "Username" id="inputformdaftar"></td>
                </tr>
                <tr>
                    <td> <input type = "password" name = "password" placeholder = "Password" id="inputformdaftar"></td>
                </tr>
                <tr align="center">
                    <td><input type = "submit" id="inputformuser" value= "Daftar"> </td>
                </tr>
                <tr align="center">
                    <td> <a href = "formlogin.php" class="formlogin"> Sudah memiliki akun? </a></td>
                </tr>
            </table>   
        </form>
    </div>
</body>
</html>