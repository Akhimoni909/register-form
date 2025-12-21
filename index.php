<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="register-form-text">
            <h2>Register</h2>
        </div>
      
            <form action="connect.php" method="post">
                <div class="form-group">
                <input type="text" placeholder="First Name" id="firstNsme" name="firstName" required>
                    
                </div>
                  <div class="form-group">
                <input type="text" placeholder="Last Name" id="lastName" name="lastName" required>
                    
                </div>
                  <div class="form-group">
                
                  <select name="gender" required>
                    <option value="">Gender</option>
                    <option value="male" name="gender">Male</option>
                    <option value="female" name="gender">Female</option>
                    <option value="others" name="gender">Others</option>
                  </select>
                    
                </div>
                  <div class="form-group">
                <input type="email" placeholder="E-mail" id="email" name="email" required>
                    
                </div>
                  <div class="form-group">
                <input type="password" placeholder="Password" id="password" name="password" required>
                    
                </div>
            
                <button type="submit" name="submit">Submit</button>
            </form>
            <p>Already have an account? <a href="#">Login</a></p>
        </div>
    </div>
    
</body>
</html>