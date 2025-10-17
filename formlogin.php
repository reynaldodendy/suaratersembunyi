<html>
<head>
    <title>
        Form login Pengguna
    </title>
    <link rel="stylesheet" href="css/styleformlogin.css">
    <style>
        body {
  font-family: Arial, sans-serif;
  background-color: #222831;
  margin: 0;
  padding: 0;
}
.popup {
  background: #515964;
  border: 2px solid rgb(255, 255, 255);
  padding: 40px;
  text-align: center;
  margin: 100px;
  margin-left: auto;
  margin-right: auto;
  border-radius: 8px;
  height: 60%;
  width: 40%;
}

.formdaftaruser {
  background: #ffffff;
  padding: 12px 0px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 1);
  width: 80%;
  height: auto;
  margin: auto;
  margin-top: 20px;
}

table {
  width: 90%;
  border-collapse: collapse;
}

#inputformlogin {
  width: 100%;
  height: 35px;
  margin: 7px auto;
  border: 1px solid #000000;
  border-radius: 4px;
  box-sizing: border-box;
  text-align: center;
  font-size: 12px;
}

#inputformuser {
  background: #7d8e95;
  margin-top: 10px;
  margin-bottom: 10px;
  width: 225px;
  height: 35px;
  color: #fff;
  border: none;
  border-radius: 4px;
  font-size: 12px;
  cursor: pointer;
  transition: background 0.3s;
}

#logo {
  width: 300px;
}

#inputformuser:hover {
  background: #000000;
}

.formmasuk {
  text-decoration: none;
  color: #000000;
  font-size: 14px;
  transition: color 0.3s;
}

.formmasuk:hover {
  color: #7d8e95;
  text-decoration: underline;
}




@media only screen and (max-width: 768px), 
       screen and (max-device-width: 768px), 
       (orientation: portrait) {
  .popup {
    width: 85%;
    padding: 25px;
    margin: auto ;
    height: 480px;
    margin-left: auto;
    margin-right: auto;
    margin-top: 600px;
  }

  #logo {
    width: 400px;
  }

  .formdaftaruser {
    width: 100%;
    height: 50%;
  }

  #inputformlogin {
    font-size: 20px;
    height: 50px;
  }

  #inputformuser {
    width: 100%;
    font-size: 13px;
    width: 50%;
    margin-top: 30px;
  }

  .formmasuk {
    font-size: 13px;
    
  }
}
    </style>
</head>
<body>
    <div class="popup">
         <img src="./asset/Logo.png" alt="logo" id="logo" > 
        <form method = "POST" action = "login.php" class="formdaftaruser">
        <table align = "center">
            <tr>
                <td> <input type = "text" name = "username" placeholder = "Masukkan Username Anda" id="inputformlogin"> </td>
            </tr>
            <tr>
                <td> <input type = "password" name = "password" placeholder = "Masukkan Password Anda" id="inputformlogin"> </td>
            </tr>
            <tr align="center">
                <td> <input type = "submit" value = "Login" id="inputformuser"> </td>
            </tr>
            <tr align="center">
                <td><a href = "formdaftar.php" class="formmasuk">Belum punya akun?</a></td>
            </tr>
        </table>
    </form>
    </div>
</body>
</html>