<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $id = $row['id'];
            $username = $row['username'];
            $hashed_password = $row['password'];
            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Email not found.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Chat - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans bg-[url('assets/bgImage.svg')] bg-cover text-[#1e2a3a] leading-normal" 
      style="font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;">
    
    <div class="flex items-center justify-center min-h-screen px-4">
        
        <!-- Responsive container -->
        <div class="flex flex-col md:flex-row items-center justify-center gap-6 md:gap-[50px] my-[8%] w-full max-w-4xl">
            
            <!-- Logo - Hidden on small screens -->
            <div class="hidden md:block">
                <img 
                    class="w-[25vw] max-w-[300px]" 
                    src="assets/logo_big.svg" 
                    alt="logo image"
                >
            </div>
            
            <!-- Login Card -->
            <div class="w-full max-w-[420px] border-2 border-gray-500 bg-white/[0.08] text-white p-4 sm:p-6 flex flex-col gap-4 sm:gap-6 rounded-lg shadow-lg">
                
                <!-- Mobile Logo -->
                <div class="md:hidden flex justify-center mb-2">
                    <img 
                        class="w-16 h-16" 
                        src="assets/logo_big.svg" 
                        alt="logo image"
                    >
                </div>
                
                <h2 class="text-xl sm:text-2xl font-bold">Login</h2>
                
                <?php if (isset($error)): ?>
                    <p class="text-red-500 text-sm -mt-2 sm:-mt-3 mb-1 sm:mb-3"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
                
                <form method="POST" class="flex flex-col">
                    <input 
                        class="block w-full my-2 sm:my-3 py-2.5 sm:py-3 px-3 sm:px-3.5 text-sm sm:text-base border border-[#ccd7e4] rounded-lg 
                               transition-all duration-200 ease 
                               focus:outline-none focus:border-[#2c7be5] focus:ring-[3px] focus:ring-[#2c7be5]/10"
                        type="email" 
                        name="email" 
                        placeholder="Email" 
                        required
                    >
                    
                    <input 
                        class="block w-full my-2 sm:my-3 py-2.5 sm:py-3 px-3 sm:px-3.5 text-sm sm:text-base border border-[#ccd7e4] rounded-lg 
                               transition-all duration-200 ease 
                               focus:outline-none focus:border-[#2c7be5] focus:ring-[3px] focus:ring-[#2c7be5]/10"
                        type="password" 
                        name="password" 
                        placeholder="Password" 
                        required
                    >
                    
                    <button 
                        class="block w-full my-2 sm:my-3 py-2.5 sm:py-3 px-3 sm:px-3.5 text-sm sm:text-base font-semibold text-white bg-[#2c7be5] 
                               border-none rounded-lg cursor-pointer 
                               transition-all duration-200 ease 
                               hover:bg-[#1a68d1] active:scale-[0.98]"
                        type="submit"
                    >
                        Login
                    </button>
                </form>
                
                <p class="text-sm sm:text-base text-center">
                    Don't have an account? 
                    <a href="register.php" class="text-blue-400 hover:underline">Register</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>