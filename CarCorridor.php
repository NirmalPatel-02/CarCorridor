<?php 
    session_start();

    include("connection.php");

    if($_SERVER['REQUEST_METHOD']== "POST"){
        $username = $_POST[ 'username' ];
        $email    = $_POST[ 'email' ];
        $pass     = $_POST[ 'pass' ];
        $confpass = $_POST[ 'confpass' ];
        $mobile   = $_POST[ 'mobile' ];
        $license  = $_POST[ 'license' ];
        $state    = $_POST[ 'state' ];
        $city     = $_POST[ 'city' ];
        $checkquery ="SELECT * FROM `carcorridor`.`block` WHERE email = '$email'";
        $count = mysqli_query($conn,$checkquery);
        $numofrow = mysqli_num_rows($count);
        if($numofrow== 0){
            if($username == null || $email == null || $pass==null || $mobile== null || $license ==null ||$state =='Select State'|| $city == 'Select City'){
                // echo '<script>alert("Fill All Details")</script>';
            }
            else{
                if($pass == $confpass){
                    $sql="INSERT INTO `carcorridor`.`users` (`id`, `username`, `email`, `mobile`, `pass` , `license` ,`state` , `city`) VALUES (NULL, '$username', '$email', '$mobile', '$pass' , '$license' ,'$state' , '$city');";
                    mysqli_query($conn,$sql);
                }
                else{
                  // echo '<script>alert("Password and Confirm Password should be Same")</script>';
                }
            }
        }
        else{
            echo '<script>alert("This Account Is Block From Site")</script>';
        }
    } 
    if(!empty($_GET) && $_SERVER['REQUEST_METHOD'] == "GET"){
        $email=$_GET[ 'email' ];
        $pass=$_GET[ 'pass' ];
        $checkquery ="SELECT * FROM `carcorridor`.`block` WHERE email = '$email'";
        $count = mysqli_query($conn,$checkquery);
        $numofrow = mysqli_num_rows($count);
        if($numofrow==0){
          $checkforadmin ="SELECT * FROM `carcorridor`.`admin` WHERE email = '$email' and pass = '$pass'";
          $countadmin = mysqli_query($conn,$checkforadmin);
          $numofadmin = mysqli_num_rows($countadmin);
            if($numofadmin != 0){ 
                header("location:adminmain.php");
            }
            else{
                $sql="Select * from `carcorridor`.`users` where email = '$email' AND pass ='$pass'";
                $result = mysqli_query($conn,$sql);
                $num = mysqli_num_rows($result);
                $data = mysqli_fetch_array($result);
                if($num==1){
                    $login = true;
                    $_SESSION['new']= $data['id'];
                    $_SESSION['loggedin'] = $login;
                    $_SESSION['username'] = $data['username'];
                    $_SESSION['email'] = $data['email'];  
                    header("location:Main.php");
                }
                else{
                  echo '<script>alert("Email Or Password is Wrong")</script>';
                }
            }
        }
        else{
          echo '<script>alert("This Account Is Block From Site")</script>';
        }
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>CarConnect</title>
        <link rel="stylesheet" href="nevigationbar.css">
        <script src="main.js"></script>
        <script>
            if ( window.history.replaceState ) {
                window.history.replaceState( null, null, window.location.href );
            }
            function configureDropDownListsstate(state, carname) {
              var Gujarat = [
              'Select City',
              'Ahmedabad',
              'Surat',
              'Vadodara',
              'Rajkot',
              'Bhavnagar',
              'Jamnagar',
              'Junagadh',
              'Bhuj',
              'Gandhinagar',
              'Porbandar',
              'Anand',
              ];

              var Maharashtra = [
                'Select City',
              'Mumbai',
              'Pune',
              'Nagpur',
              'Thane',
              'Nashik',
              'Navi Mumbai'
              ];
              
              var UttarPradesh = [
                'Select City',
              'Agra',
              'Lucknow',
              'Varanasi',
              'Prayagraj',
              'Kanpur',
              'Mathura',
              'Vrindavan',
              'Noida',
              ];
              
              var Uttarakhand = [
                'Select City',
              'Dehradun',
              'Haridwar',
              'Rishikesh',
              'Nainital',
              'Haldwani',
              'Roorkee',
              'Kashipur',
              'Pantnagar',
              'Mussoorie',
              'Uttarkashi'
              ];
              
              var Karnataka = [
                'Select City',
              'Bengaluru',
              'Mysuru',
              'Mangaluru',
              'Belagavi',
              'Davanagere',
              'Ballari',
              'Shimoga'       
              ];
              
              var Odisha = [
                'Select City',
              'Bhubaneswar',
              'Cuttack',
              'Rourkela',
              'Berhampur',
              'Sambalpur',
              'Puri',
              'Balasore',
              'Bhadrak',
              'Baripada'    
              ];
              
              var Nagaland = [
                'Select City',
              'Kohima',
              'Dimapur',
              'Phek',
              'Mon',
              'Tuensang',
              'Longleng',
              'Kiphire'
              ];
              
              var Mizoram = [
                'Select City',
              'Aizawl',
              'Lunglei',
              'Champhai',
              'Saiha',
              'Thenzawl',
              'Khawbung'    
              ];
              
              var Meghalaya = [
                'Select City',
              'Shillong',
              'Tura',
              'Jowai',
              'Cherrapunji',
              'Nongstoin',
              'Nongpoh',
              'Dawki'    
              ];
              
              var Manipur = [
                'Select City',
              'Imphal',
              'Ukhrul',
              'Churachandpur',
              'Thoubal',
              'Senapati',
              'Bishnupur',    
              ];
              
              var Madhya_Pradesh  = [
                'Select City',
              'Indore',
              'Bhopal',
              'Gwalior',
              'Jabalpur',
              'Ujjain',
              'Mandu',
              'Sagar',
              'Orchha'
              ];
              
              var Kerala = [
                'Select City',
              'Thiruvananthapuram',
              'Kochi',
              'Kozhikode',
              'Kollam',
              'Thrissur',
              'Kottayam',
              'Malappuram',
              'Kannur'  
              ];
              
              var Jharkhand = [
                'Select City',
              'Ranchi',
              'Jamshedpur',
              'Dhanbad',
              'Bokaro',
              'Hazaribagh',
              'Giridih',
              'Deoghar'
              ];
              
              var Jammu_and_Kashmir = [
                'Select City',
              'Srinagar',
              'Jammu',
              'Leh',
              'Gulmarg',
              'Pahalgam',
              'Anantnag',
              'Udhampur',
              'Baramulla',
              'Kathua',
              'Sopore'
              ];
              
              var Himachal_Pradesh = [
                'Select City',
              'Shimla',
              'Manali',
              'Kufri',
              'Mandi',
              'Solan',
              'Bilaspur',
              'Chamba'
              ];
              
              var Haryana = [
                'Select City',
              'Gurugram',
              'Faridabad',
              'Karnal',
              'Panchkula',
              'Ambala',
              'Panipat',
              'Hisar',
              'Rohtak',
              'Yamunanagar',
              'Bhiwani'
              ];
              
              var Goa = [
                'Select City',
              'Panaji',
              'Vasco da Gama',
              'Margao',
              'Mapusa',
              'Ponda'
              ];
              
              var Chhattisgarh = [
                'Select City',
              'Raipur',
              'Bhilai',
              'Bilaspur',
              'Durg',
              'Jagdalpur',
              'Korba',
              'Ambikapur'
              ];
              
              var Bihar = [
                'Select City',
              'Patna',
              'Gaya',
              'Bhagalpur',
              'Darbhanga',
              'Sasaram',
              'Hajipur'
              ];
              
              var Assam = [
                'Select City',
              'Guwahati',
              'Dibrugarh',
              'Jorhat',
              'Silchar',
              'Tezpur',
              'Nagaon'
              ];
              
              var Arunachal_Pradesh = [
                'Select City',
              'Itanagar',
              'Pasighat',
              'Tawang',
              'Ziro',
              'Namsai',
              'Along'
              ];
              
              var Andhra_Pradesh = [
                'Select City',
              'Visakhapatnam',
              'Vijayawada',
              'Tirupati',
              'Guntur',
              'Nellore'
              ];

                switch (state.value) {
                case 'Gujarat':
                city.options.length = 0;
                  for (i = 0; i < Gujarat.length; i++) {
                    createOptionstate(city, Gujarat[i],Gujarat[i]);
                  }
                  break;
                case 'Maharashtra':
                city.options.length = 0;
                  for (i = 0; i < Maharashtra.length; i++) {
                    createOptionstate(city, Maharashtra[i],Maharashtra[i]);
                  }
                  break;
                case 'UttarPradesh':
                city.options.length = 0;
                  for (i = 0; i < UttarPradesh.length; i++) {
                    createOptionstate(city, UttarPradesh[i],UttarPradesh[i]);
                  }
                  break;
                  case 'Uttarakhand':
                city.options.length = 0;
                  for (i = 0; i < Uttarakhand.length; i++) {
                    createOptionstate(city, Uttarakhand[i],GujarUttarakhandat[i]);
                  }
                  break;
                  case 'Karnataka':
                city.options.length = 0;
                  for (i = 0; i < Karnataka.length; i++) {
                    createOptionstate(city, Karnataka[i],Karnataka[i]);
                  }
                  break;
                  case 'Odisha':
                city.options.length = 0;
                  for (i = 0; i < Odisha.length; i++) {
                    createOptionstate(city, Odisha[i],Odisha[i]);
                  }
                  break;
                  case 'Nagaland':
                city.options.length = 0;
                  for (i = 0; i < Nagaland.length; i++) {
                    createOptionstate(city, Nagaland[i],Nagaland[i]);
                  }
                  break;
                  case 'Mizoram':
                city.options.length = 0;
                  for (i = 0; i < Mizoram.length; i++) {
                    createOptionstate(city, Mizoram[i],Mizoram[i]);
                  }
                  break;
                  case 'Meghalaya':
                city.options.length = 0;
                  for (i = 0; i < Meghalaya.length; i++) {
                    createOptionstate(city, Meghalaya[i],Meghalaya[i]);
                  }
                  break;
                  case 'Manipur':
                city.options.length = 0;
                  for (i = 0; i < Manipur.length; i++) {
                    createOptionstate(city, Manipur[i],Manipur[i]);
                  }
                  break;
                  case 'Madhya Pradesh':
                city.options.length = 0;
                  for (i = 0; i < Madhya_Pradesh.length; i++) {
                    createOptionstate(city, Madhya_Pradesh[i],Madhya_Pradesh[i]);
                  }
                  break;
                  case 'Kerala':
                city.options.length = 0;
                  for (i = 0; i < Kerala.length; i++) {
                    createOptionstate(city, Kerala[i],Kerala[i]);
                  }
                  break;
                  case 'Jharkhand':
                city.options.length = 0;
                  for (i = 0; i < Jharkhand.length; i++) {
                    createOptionstate(city, Jharkhand[i],Jharkhand[i]);
                  }
                  break;
                  case 'Jammu and Kashmir':
                city.options.length = 0;
                  for (i = 0; i < Jammu_and_Kashmir.length; i++) {
                    createOptionstate(city, Jammu_and_Kashmir[i],Jammu_and_Kashmir[i]);
                  }
                  break;
                  case 'Himachal Pradesh':
                city.options.length = 0;
                  for (i = 0; i < Himachal_Pradesh.length; i++) {
                    createOptionstate(city, Himachal_Pradesh[i],Himachal_Pradesh[i]);
                  }
                  break;
                  case 'Haryana':
                city.options.length = 0;
                  for (i = 0; i < Haryana.length; i++) {
                    createOptionstate(city, Haryana[i],Haryana[i]);
                  }
                  break;
                  case 'Goa':
                city.options.length = 0;
                  for (i = 0; i < Goa.length; i++) {
                    createOptionstate(city, Goa[i],Goa[i]);
                  }
                  break;
                  case 'Chhattisgarh':
                city.options.length = 0;
                  for (i = 0; i < Chhattisgarh.length; i++) {
                    createOptionstate(city, Chhattisgarh[i],Chhattisgarh[i]);
                  }
                  break;
                  case 'Bihar':
                city.options.length = 0;
                  for (i = 0; i < Bihar.length; i++) {
                    createOptionstate(city, Bihar[i],Bihar[i]);
                  }
                  break;
                  case 'Assam':
                city.options.length = 0;
                  for (i = 0; i < Assam.length; i++) {
                    createOptionstate(city, Assam[i],Assam[i]);
                  }
                  break;
                  case 'Arunachal Pradesh':
                city.options.length = 0;
                  for (i = 0; i < Arunachal_Pradesh.length; i++) {
                    createOptionstate(city, Arunachal_Pradesh[i],Arunachal_Pradesh[i]);
                  }
                  break;
                  case 'Andhra Pradesh':
                city.options.length = 0;
                  for (i = 0; i < Andhra_Pradesh.length; i++) {
                    createOptionstate(city, Andhra_Pradesh[i],Andhra_Pradesh[i]);
                  }
                  break;
                default:
                  ddl2.options.length = 0;
                  break;
              }
            }
            function createOptionstate(ddl, text, value) {
              var opt = document.createElement('option');
              opt.value = value;
              opt.text = text;
              ddl.options.add(opt);
            }
            
        </script>
    </head>
    <body>
            
        <div id="nevimage">
            <div id="nevbar">
                <div id="title"><h1><b style="color: red;">C</b>ar<b style="color: red;">C</b>orridor</h1></div>
                <a><button id="Logins" onclick="lvisible()">Login</button></a>
                <a><button id="SignUp" onclick="visible()">SignUp</button></a>
                <div id="tag">
                    <div id="HomeBG"><div id="Home" >Home</div></div>
                    <div id="BuyBG"><div id="Buy">Buy Cars</div>
                        <div id="buyoption">
                            <a style="text-decoration: none;color:black;"><option id="buynewcar" onclick="visible()">Buy New Cars</option><a><hr>
                            <a style="text-decoration: none;color:black;"><option id="buyoldcar" onclick="visible()">Buy Old Cars</option></a><hr>
                            <a style="text-decoration: none;color:black;"><option id="comparecar" onclick="visible()">Compare Cars</option></a><hr>
                            <a style="text-decoration: none;color:black;"><option id="buyinghistory" onclick="visible()">Buying History</option></a>
                        </div>
                    </div>
                    <div id="SellBG"><div id="Sell">Sell Cars</div>
                    <div id="selloption">
                        <a style="text-decoration: none;color:black;"><option id="sellmycar" onclick="visible()">Seller Portal</option></a>
                    </div>
                    </div>
                    <div id="InfoBG"><div id="Info" onclick="visible()">Reports</div></div>
                    <div id="ServicesBG"><div id="Services" onclick="visible()">About Us</div></div>
                </div>  
                <div id="hrline"></div>     
            </div>
        </div>
        <div id="l&s">
            <div id="RForm" class="a">
                <div id="rSignUp">
                    <h3>Registration</h3>    
                </div>
                <form id="Form" method="post" onsubmit="rformvalidation()">
                    <div style="display: flex;" >
                    <div id="rformframe1">
                    <label id="nametext">Enter Your Name</label><br>
                    <input type="text" name="username" id="username" class="b" placeholder="NAME"><br>
                    <label id="emailtext">Enter Email</label><br>
                    <input type="email" name="email" id="email" class="b" placeholder="EMAIL"><br>
                    <label id="passtext">Enter Strong Password</label><br>
                    <input type="password" name="pass" id="pass" class="b" placeholder="PASSWORD"><br>
                    <label id="conftext">Confirm Password</label><br>
                    <input type="password" name="confpass" id="confpass" class="b" placeholder="CONFIRM PASSWORD"><br>
                    </div>
                    <div id="rformframe2">
                    <label id="mobiletext">Enter Mobile Number</label><br>
                    <input type="number" name="mobile" id="mobileno" class="b" placeholder="MOBILE NO." minlength="10" ><br> 
                    <label id="licensetext">Enter Driving License Number</label><br>
                    <input type="text" name="license" id="license" class="b" placeholder="SS-RR-YYYY-NNNNNNN" ><br>   
                    <label id="statetext">Select State</label><br>
                    <select id="state"  onchange="configureDropDownListsstate(this,document.getElementById('city'))" name="state">
                        <option>Select State</option>
                        <option>Gujarat</option>
                        <option>Maharashtra</option>
                        <option>UttarPradesh</option>
                        <option>Uttarakhand</option>
                        <option>Karnataka</option>
                        <option>Odisha</option>
                        <option>Nagaland</option>
                        <option>Mizoram</option>
                        <option>Meghalaya</option>
                        <option>Manipur</option>
                        <option>Madhya Pradesh</option>
                        <option>Kerala</option>
                        <option>Jharkhand</option>
                        <option>Jammu and Kashmir</option>
                        <option>Himachal Pradesh</option>
                        <option>Haryana</option>
                        <option>Goa</option>
                        <option>Chhattisgarh</option>
                        <option>Bihar</option>
                        <option>Assam</option>
                        <option>Arunachal Pradesh</option>
                        <option>Andhra Pradesh</option>
                        <select><br>
                    <label id="citytext">Select City</label><br>
                        <select id="city" name="city">
                        <option>Select City</option>
                        <select><br>
                    </div>
                    </div><br>
                    <a id="gotologin" onclick="lvisible()">Already Have Account? Login</a><br><br>
                    <button id="submmit" type="submit">REGISTER</button>
                  </form>
                <button id="close" onclick="rclose()">X</button>
            </div>
            <div id="LForm" class="a">
                <div id="login">
                    <h3>LogIn</h3>    
                </div>
                <form  id="Form" method="get"  onsubmit="lformvalidation()">
                    <label id="lemailtext">Enter Email</label>
                    <input type="email" name="email" id="lemail" class="b" placeholder="EMAIL"><br>
                    <label id="lpasstext">Enter Password</label>
                    <input type="password" name="pass" id="lpass" class="b" placeholder="PASSWORD"><br>
                    <a id="gotosignup" onclick="visible()">Dont Have Account? SignUp</a><br><br>
                    <button id="lsubmmit" type="submit">LOGIN</button>
                </form>
                <button id="close" onclick="lclose()">X</button>
            </div>
            
        </div>
<div class="slideshow-container" id="slideshow">

    <div class="mySlides fade">
      <div class="numbertext">1 / 3</div>
      <img src="home3.jpeg" style="width:100%;height:550px;">
      <div class="text">Sell Your Cars</div>
      <div class="desc"><a>Fill details and sell your cars . That will help to find customers from all over India . They can also make Trades on it</a></div>
    </div>
            
    <div class="mySlides fade">
      <div class="numbertext">2 / 3</div>
      <img src="home2.jpg" style="width:100%;height:550px;">
      <div class="text">Information</div>
      <div class="desc"><a>View all details about any cars that help u to know and buy that car . Also u can view used cars.</a></div>
    </div>
            
    <div class="mySlides fade">
      <div class="numbertext">3 / 3</div>
      <img src="home1.jpg" style="width:100%;height:550px;">
      <div class="text">Trades</div>
      <div class="desc"><a>Make trade on any used car and write descripton on it. that will help seller to know your intrest on car.</a></div>
    </div>
            
    <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
    <a class="next" onclick="plusSlides(1)">&#10095;</a>
    </div>
    <br>
            
    <div style="text-align:center">
    <span class="dot" onclick="currentSlide(1)"></span>
    <span class="dot" onclick="currentSlide(2)"></span>
    <span class="dot" onclick="currentSlide(3)"></span>
    </div>
    <div style="display: flex;position:relative;" id="midline">
        <div id="populercars">
            <img src="phantom.webp" id="image">
            <div id="cardetails">
                <h2>Phantom</h2>
                <h3>Rolls-Royce</h3>
                <h3>Rs 9,50,00,000</h3>
            </div>
            <div id="populercartext">
                <input style="visibility: hidden;position:absolute;" value="Populer" name="status">
                <button type="submit" style="background:transparent;border:0px black solid;color:white;width:400px;height:80px" onclick="visible()"><h2>View All Populer Cars</h2></button>
            </div>
        </div>
        <div id="trendingcars">
            <img src="urus.avif" id="image">
            <div id="cardetails">
                <h2>Urus</h2>
                <h3>Lamborghini</h3>
                <h3>Rs 4,47,00,000</h3>
            </div>
            <div id="populercartext">
                <input style="visibility: hidden;position:absolute;" value="Tranding" name="status">
                <button type="submit" style="background:transparent;border:0px black solid;color:white;width:400px;height:80px" onclick="visible()"><h2>View All Tranding Cars</h2></button>
            </div>
        </div>
        <div id="electriccars">
            <img src="tatapunch.jpg" id="image">
            <div id="cardetails">
                <h2>Tata Punch</h2>
                <h3>TATA</h3>
                <h3>Rs 10,14,000</h3>
            </div>
            <div id="populercartext">
                <input style="visibility: hidden;position:absolute;" value="Electric" name="status">
                <button type="submit" style="background:transparent;border:0px black solid;color:white;width:400px;height:80px" onclick="visible()"><h2>View All Electric Cars</h2></button>
            </div>
        </div>
    </div>
    <div id="portals">
        <div id="sellcars">
            <img src="sellcar.jpg" style="width: 600px;height:400px;">
            <div id="sellcartext">
                <h2>Sell Your Cars On Seller Portal</h2>
                <a><button id="sellcarbutton" onclick="visible()">Seller Portal</button></a>
            </div>
        </div>
        <div id="buyoldcars">
            <img src="oldcars.jpg" style="width: 600px;height:400px;">
            <div id="sellcartext">
                <h2>Buy And Make Trade On Old Cars</h2>
                <a><button id="sellcarbutton" onclick="visible()">View Old Cars</button></a>
            </div>
        </div>
    </div>
    <div id="rulestext">
        <h2>Rules</h2>
        <h3>-> Dont enter any wrong details about cars.</h3>
        <h3>-> No spam calls or message on sellers and buys mobile number.</h3>
        <h3>-> Dont enter any wrong or false images.</h3>
        <h3>-> Contect or report in case of any issue.</h3>
        <h3>-> Dont Miss use of seller information .</h3>
    </div>
    <script>
        let slideIndex = 1;
            showSlides(slideIndex);

            function plusSlides(n) {
              showSlides(slideIndex += n);
            }
        
            function currentSlide(n) {
              showSlides(slideIndex = n);
            }
        
            function showSlides(n) {
              let i;
              let slides = document.getElementsByClassName("mySlides");
              let dots = document.getElementsByClassName("dot");
              if (n > slides.length) {slideIndex = 1}
              if (n < 1) {slideIndex = slides.length}
              for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
              }
              for (i = 0; i < dots.length; i++) {
                dots[i].className = dots[i].className.replace(" active", "");
              }
              slides[slideIndex-1].style.display = "block";
              dots[slideIndex-1].className += " active";
            }
            document.getElementById('RForm').style.visibility ='hidden';
            document.getElementById('LForm').style.visibility ='hidden';
            function visible(){
                document.getElementById('RForm').style.visibility ='visible';
                document.getElementById('LForm').style.visibility ='hidden';
                document.getElementById("nevbar").style.opacity = 0.5;
                document.getElementById("slideshow").style.opacity = 0.5;
                document.getElementById("midline").style.opacity = 0.5;
                document.getElementById("portals").style.opacity = 0.5;
                document.getElementById("rulestext").style.opacity = 0.5;
                document.getElementById('RForm').style.zIndex =5;
                document.getElementById('LForm').style.zIndex =-5;
            }
            function lvisible(){
                document.getElementById('LForm').style.visibility ='visible';
                document.getElementById('RForm').style.visibility ='hidden';
                document.getElementById("nevbar").style.opacity = 0.5;
                document.getElementById("slideshow").style.opacity = 0.5;
                document.getElementById("midline").style.opacity = 0.5;
                document.getElementById("portals").style.opacity = 0.5;
                document.getElementById("rulestext").style.opacity = 0.5;
                document.getElementById('RForm').style.zIndex =-4;
                document.getElementById('LForm').style.zIndex =5;
            }
            function rclose(){
                document.getElementById('RForm').style.visibility ='hidden';
                document.getElementById('RForm').style.zIndex =-4;
                document.getElementById("nevbar").style.opacity = 1;
                document.getElementById("slideshow").style.opacity = 1;
                document.getElementById("midline").style.opacity = 1;
                document.getElementById("portals").style.opacity = 1;
                document.getElementById("rulestext").style.opacity = 1;
            }
            function lclose(){
                document.getElementById('LForm').style.visibility ='hidden';
                document.getElementById("nevbar").style.opacity = 1;
                document.getElementById("slideshow").style.opacity = 1;
                document.getElementById("midline").style.opacity = 1;
                document.getElementById("portals").style.opacity = 1;
                document.getElementById("rulestext").style.opacity = 1;
                document.getElementById('LForm').style.zIndex =-5;
            }
            if ( window.history.replaceState ) {
                window.history.replaceState( null, null, window.location.href );
            }
            const numberInput = document.getElementById("numberInput");

            const errorMessage = document.getElementById("error-message");
                    
                    
                    
            numberInput.addEventListener("input", function() {
            
              if (this.value.length !== 10) {
                
                errorMessage.textContent = "Please enter exactly 10 digits.";
                
              } else {
                
                errorMessage.textContent = ""; 
                
              }
            
            });
            function rformvalidation(){
            var username  = document.getElementById('username').value;
            var email =  document.getElementById('email').value;
            var pass =  document.getElementById('pass').value;
            var confpass =  document.getElementById('confpass').value;
            var mobileno =  document.getElementById('mobileno').value;
            var license =  document.getElementById('license').value;
            var state =  document.getElementById('state').value;
            var city =  document.getElementById('city').value;
             if(username == "" || email == "" || pass == "" || confpass =="" || mobileno == "" ||license == "" || state == "Select State" || city  == "Select City"){
                alert("Please Fill All Field");
                event.preventDefault();
                return false;
             }
             else if(pass != confpass){
                alert("Password and Confirm Password Should Be Same");
                event.preventDefault();
                return false;
             }
             else if(mobileno.length >10 || mobileno.length <10){
                alert("Mobile Number Should Be Of 10 Digit");
                event.preventDefault();
                return false;
             }
             else if(isNaN(mobileno)){
                alert("Mobile Number Should Not Contain Alphabet Or Symbol");
                event.preventDefault();
                return false;
             }
             else{
              return true;
             }
            }
            function lformvalidation(){
            var email =  document.getElementById('lemail').value;
            var pass =  document.getElementById('lpass').value;
             if( email == "" || pass == "" ){
                alert("Please Fill All Field");
                event.preventDefault();
                return false;
             }
             else{
              return true;
             }
            }
        </script>
    </body>
</html>