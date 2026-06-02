<?php
session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Now you can create worker account and search for workPlaces to work in.">
    <title>Create Worker account</title>
    <link rel="icon" href="../../img/logo.PNG">
    <link rel="stylesheet" href="../../include_css/normalHeader.css">
    <link rel="stylesheet" href="../css/Create_Login.css">
</head>
<body>
    <?php
    include "../../Include files/Workplace_database.php";
    if(isset($_SESSION['worker'])){
        header("location:../../Accounts/worker/");
    }elseif(isset($_SESSION['workplace'])){
        header("location:../../Accounts/workplace/");
    }
    $worker_name=$worker_password=$worker_email=$worker_type=$worker_Description=$worker_country=$worker_gender=$worker_img="";
    $worker_name_error=$worker_password_error=$worker_email_error=$worker_type_error=$worker_Description_error=$worker_country_error=$worker_gender_error="";
    $worker_name_clr=$worker_password_clr=$worker_email_clr=$worker_type_clr=$worker_Description_clr="";

    if($_SERVER['REQUEST_METHOD']=="POST"){
        $worker_name=$_POST['Worker_name'];
        $worker_password=$_POST['Worker_password'];
        $worker_email=$_POST['Worker_email'];
        $worker_type=$_POST['Worker_type'];
        $worker_Description=$_POST['Worker_Description'];
        $worker_country=$_POST['Worker_counrty'];
        $worker_img=$_FILES["worker_img"]["name"];
        $worker_Tmp =$_FILES["worker_img"]["tmp_name"];
        $sql=$conn->prepare("SELECT * FROM workers where worker_password='$worker_password'");
        $sql->execute();
        $rowNom=$sql->rowcount();
        $sql2=$conn->prepare("SELECT * FROM workers where worker_email='$worker_email'");
        $sql2->execute();
        $rowNom2=$sql2->rowcount();
        if(empty($worker_name)){
            $worker_name_error="Worker name can't be empty";
            $worker_name_clr="1px solid #eb0707";
        }
        if(strlen($worker_password)<8){
            $worker_password_error="Password can't be lessthan 8 characters";
            $worker_password_clr="1px solid #eb0707";
        }elseif(ctype_digit($worker_password)=="true"){
            $worker_password_error="Password must contain at least one letter";
            $workplace_password_clr="1px solid #eb0707";  
        }elseif(ctype_alpha($worker_password)=="true"){
            $worker_password_error="Password must contain at least one number";
            $worker_password_clr="1px solid #eb0707"; 
        }elseif( $rowNom > 0 ){
            $worker_password_error="Password  is already used";
            $worker_password_clr="1px solid #eb0707"; 
        }
        if(empty($worker_email)){
            $worker_email_error="Email can't be empty";
            $worker_email_clr="1px solid #eb0707";
        }elseif(!filter_var($worker_email, FILTER_VALIDATE_EMAIL)){
            $worker_email_error="Invalid Email format";
            $worker_email_clr="1px solid #eb0707";
        }elseif( $rowNom2 > 0 ){
            $worker_email_error="Email is already used";
            $worker_email_clr="1px solid #eb0707";
        }
        if(empty($worker_type)){
            $worker_type_error=" Worker Career can't be empty";
            $worker_type_clr=" 1px solid #eb0707";
        }
        if(empty($worker_Description)){
            $worker_Description_error="Worker description can't be empty";
            $worker_Description_clr="1px solid #eb0707";
        }elseif(strlen($worker_Description)<50 ){
            $worker_Description_error="Worker description can't be lessthan 80 characters ";
            $worker_Description_clr="1px solid #eb0707";
       }elseif( strlen($worker_Description)>6500 ){
            $worker_Description_error="Worker description can't be morethan 6500 characters ";
            $worker_Description_clr="1px solid #eb0707";
       }
       if($worker_country=="country"){
           $worker_country_error="Please choose a country";
       }
       if(isset($_POST['worker_gender'])){
           $worker_gender=$_POST['worker_gender'];
       }else{
        $worker_gender_error="Please choose gender";
       }
       if(empty($worker_name_error) && empty($worker_password_error) && empty($worker_email_error) && empty($worker_type_error) && empty($worker_Description_error) && empty($worker_country_error) && empty($worker_gender_error)){
        if(!empty($worker_img)){
            $workerImgName="worker"."_".rand(1,100000)."_".$worker_img;
           }else{
               if($worker_gender=="Male"){
                   $workerImgName="male.JPG";
               }else{
                $workerImgName="female.JPG";
               }
           }
           $_SESSION['workerName']=$worker_name;
           $_SESSION['workerPassword']=$worker_password;
           $_SESSION['workerEmail']=$worker_email;
           $_SESSION['workerType']=$worker_type;
           $_SESSION['workerDescription']=$worker_Description;
           $_SESSION['workerCountry']=$worker_country;
           $_SESSION['workerGender']=$worker_gender;
           $_SESSION['workerImg']=$workerImgName;
           move_uploaded_file( $worker_Tmp ,"../../Uploaded_img/" . $workerImgName);
           $sql3=$conn->prepare("SELECT * FROM worker_verify where email='$worker_email'");
           $sql3->execute();
           $rowNom3=$sql3->rowcount();
           if($rowNom3>0){
            $sql4=$conn->prepare("DELETE FROM worker_verify WHERE email='$worker_email'");
            $sql4->execute();
            $code=random_int(100000, 999999);
            $stmt = $conn->prepare("INSERT INTO worker_verify (code,email)VALUES ( :code,:email)");
                        $stmt->bindParam(':code', $code);
                        $stmt->bindParam(':email', $worker_email);
                        $stmt->execute();
                        $to=$_SESSION['workerEmail'];
                        $subject="E-mail Verification";
                        $from="from:careersearch.career@gmail.com";
                        mail($to,$subject,$code,$from);
           }else{
            $code=random_int(100000, 999999);
            $stmt = $conn->prepare("INSERT INTO worker_verify (code,email)VALUES ( :code,:email)");
                        $stmt->bindParam(':code', $code);
                        $stmt->bindParam(':email', $worker_email);
                        $stmt->execute();
                        $to=$_SESSION['workerEmail'];
                        $subject="E-mail Verification";
                        $from="from:careersearch.career@gmail.com";
                        mail($to,$subject,$code,$from);
           }
           header('location:Verify_Email.php');
       }
    }
    ?>
    <header><img src="../../img/logo.PNG"></header>
    <section>
        <h1>Create Worker account</h1>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post" enctype="multipart/form-data">
        <div class="area">
            <input type="text" name="Worker_name" placeholder="Worker name" style="border:<?php echo $worker_name_clr?>" value="<?php echo $worker_name?>">
            <span class="error"><?php echo $worker_name_error;?></span>
        </div>
        <div class="area">
            <input type="password" name="Worker_password" id="pass" placeholder="Worker password" autocomplete="off" style="border:<?php echo $worker_password_clr?>" value="<?php echo $worker_password?>">
            <span class="eye" onclick="show()"><i class="fas fa-eye eye"></i></span>
            <span class="eye-slash" onclick="show()"><i class="fa-solid fa-eye-slash"></i></span>
            <span class="error"><?php echo $worker_password_error;?></span>

        </div>
        <div class="area">
            <input type="text" name="Worker_email" placeholder="Worker E-mail" style="border:<?php echo $worker_email_clr?>" value="<?php echo $worker_email?>">
            <span class="error"><?php echo $worker_email_error?></span>
        </div>
        <div class="area">
        <input type="text" name="Worker_type" placeholder="Worker career" autocomplete="off" style="border:<?php echo $worker_type_clr?>" value="<?php echo $worker_type?>">
        <span class="error"><?php echo $worker_type_error?></span>

        </div>
        <div class="area">
            <textarea name="Worker_Description" placeholder="Worker description" cols="30" rows="10" style="border:<?php echo $worker_Description_clr?>" value="<?php echo $worker_Description?>"></textarea>
        <span class="error err"><?php echo $worker_Description_error?></span>

        </div>
        <div class="area">
            <select name="Worker_counrty" >
                <option value="country" id="count">Country</option>
                <option value="Afghanistan">Afghanistan</option>
                <option value="Albania">Albania</option>
                <option value="Algeria">Algeria</option>
                <option value="Andorra">Andorra</option>
                <option value="Angola">Angola</option>
                <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                <option value="Argentina">Argentina</option>
                <option value="Australia">Australia</option>
                <option value="Austria">Austria</option>
                <option value="Azerbaijan">Azerbaijan</option>
                <option value="Bahamas">Bahamas</option>
                <option value="Bahrain">Bahrain</option>
                <option value="Bangladesh">Bangladesh</option>
                <option value="Barbados">Barbados</option>
                <option value="Belarus">Belarus</option>
                <option value="Belgium">Belgium</option>
                <option value="Belize">Belize</option>
                <option value="Benin">Benin</option>
                <option value="Bhutan">Bhutan</option>
                <option value="Bolivia">Bolivia</option>
                <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                <option value="Botswana">Botswana</option>
                <option value="Brazil">Brazil</option>
                <option value="Brunei">Brunei</option>
                <option value="Bulgaria">Bulgaria</option>
                <option value="Burkina Faso">Burkina Faso</option>
                <option value="Burundi">Burundi</option>
                <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                <option value="Cabo Verde">Cabo Verde</option>
                <option value="Cambodia">Cambodia</option>
                <option value="Cameroon">Cameroon</option>
                <option value="Canada">Canada</option>
                <option value="Central African Republic">Central African Republic</option>
                <option value="Chad">Chad</option>
                <option value="Chile">Chile</option>
                <option value="China">China</option>
                <option value="Colombia">Colombia</option>
                <option value="Comoros">Comoros</option>
                <option value="Congo (Congo-Brazzaville)">Congo (Congo-Brazzaville)</option>
                <option value="Costa Rica">Costa Rica</option>
                <option value="Croatia">Croatia</option>
                <option value="Cuba">Cuba</option>
                <option value="Cyprus">Cyprus</option>
                <option value="Czechia (Czech Republic)">Czechia (Czech Republic)</option>
                <option value="Democratic Republic of the Congo">Democratic Republic of the Congo</option>
                <option value="Denmark">Denmark</option>
                <option value="Djibouti">Djibouti</option>
                <option value="Dominica">Dominica</option>
                <option value="Dominican Republic">Dominican Republic</option>
                <option value="Ecuador">Ecuador</option>
                <option value="Egypt">Egypt</option>
                <option value="El Salvador">El Salvador</option>
                <option value="Equatorial Guinea">Equatorial Guinea</option>
                <option value="Eritrea">Eritrea</option>
                <option value="Estonia">Estonia</option>
                <option value='Eswatini (fmr. "Swaziland")'>Eswatini (fmr. "Swaziland")</option>
                <option value="Ethiopia">Ethiopia</option>
                <option value="Fiji">Fiji</option>
                <option value="Finland">Finland</option>
                <option value="France">France</option>
                <option value="Gabon">Gabon</option>
                <option value="Gambia">Gambia</option>
                <option value="Georgia">Georgia</option>
                <option value="Germany">Germany</option>
                <option value="Ghana">Ghana</option>
                <option value="Greece">Greece</option>
                <option value="Grenada">Grenada</option>
                <option value="Guatemala">Guatemala</option>
                <option value="Guinea">Guinea</option>
                <option value="Guinea-Bissau">Guinea-Bissau</option>
                <option value="Guyana">Guyana</option>
                <option value="Haiti">Haiti</option>
                <option value="Holy See">Holy See</option>
                <option value="Honduras">Honduras</option>
                <option value="Hungary">Hungary</option>
                <option value="Iceland">Iceland</option>
                <option value="India">India</option>
                <option value="Indonesia">Indonesia</option>
                <option value="Iran">Iran</option>
                <option value="Iraq">Iraq</option>
                <option value="Ireland">Ireland</option>
                <option value="Israel">Israel</option>
                <option value="Italy">Italy</option>
                <option value="Jamaica">Jamaica</option>
                <option value="Japan">Japan</option>
                <option value="Jordan">Jordan</option>
                <option value="JKazakhstan">Kazakhstan</option>
                <option value="Kenya">Kenya</option>
                <option value="Kiribati">Kiribati</option>
                <option value="Kuwait">Kuwait</option>
                <option value="Kyrgyzstan">Kyrgyzstan</option>
                <option value="Laos">Laos</option>
                <option value="Latvia">Latvia</option>
                <option value="Lebanon">Lebanon</option>
                <option value="Lesotho">Lesotho</option>
                <option value="Liberia">Liberia</option>
                <option value="Libya">Libya</option>
                <option value="Liechtenstein">Liechtenstein</option>
                <option value="Lithuania">Lithuania</option>
                <option value="Luxembourg">Luxembourg</option>
                <option value="Madagascar">Madagascar</option>
                <option value="Malawi">Malawi</option>
                <option value="Malaysia">Malaysia</option>
                <option value="Maldives">Maldives</option>
                <option value="Mali">Mali</option>
                <option value="Malta">Malta</option>
                <option value="Marshall Islands">Marshall Islands</option>
                <option value="Mauritania">Mauritania</option>
                <option value="Mauritius">Mauritius</option>
                <option value="Mexico">Mexico</option>
                <option value="Micronesia">Micronesia</option>
                <option value="Moldova">Moldova</option>
                <option value="Monaco">Monaco</option>
                <option value="Mongolia">Mongolia</option>
                <option value="Montenegro">Montenegro</option>
                <option value="Morocco">Morocco</option>
                <option value="Mozambique">Mozambique</option>
                <option value="Myanmar (formerly Burma)">Myanmar (formerly Burma)</option>
                <option value="Namibia">Namibia</option>
                <option value="Nauru">Nauru</option>
                <option value="Nepal">Nepal</option>
                <option value="Netherlands">Netherlands</option>
                <option value="New Zealand">New Zealand</option>
                <option value="Nicaragua">Nicaragua</option>
                <option value="Niger">Niger</option>
                <option value="Nigeria">Nigeria</option>
                <option value="North Korea">North Korea</option>
                <option value="North Macedonia">North Macedonia</option>
                <option value="Norway">Norway</option>
                <option value="Oman">Oman</option>
                <option value="Pakistan">Pakistan</option>
                <option value="Palau">Palau</option>
                <option value="Palestine State">Palestine State</option>
                <option value="Panama">Panama</option>
                <option value="Papua New Guinea">Papua New Guinea</option>
                <option value="Paraguay">Paraguay</option>
                <option value="Peru">Peru</option>
                <option value="Philippines">Philippines</option>
                <option value="Poland">Poland</option>
                <option value="Portugal">Portugal</option>
                <option value="Qatar">Qatar</option>
                <option value="Romania">Romania</option>
                <option value="Russia">Russia</option>
                <option value="Rwanda">Rwanda</option>
                <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                <option value="Saint Lucia">Saint Lucia</option>
                <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                <option value="Samoa">Samoa</option>
                <option value="San Marino">San Marino</option>
                <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                <option value="Saudi Arabia">Saudi Arabia</option>
                <option value="Senegal">Senegal</option>
                <option value="Serbia">Serbia</option>
                <option value="Seychelles">Seychelles</option>
                <option value="Sierra Leone">Sierra Leone</option>
                <option value="Singapore">Singapore</option>
                <option value="Slovenia">Slovenia</option>
                <option value="Solomon Islands">Solomon Islands</option>
                <option value="Somalia">Somalia</option>
                <option value="South Africa">South Africa</option>
                <option value="South Korea">South Korea</option>
                <option value="South Sudan">South Sudan</option>
                <option value="Spain">Spain</option>
                <option value="Sri Lanka">Sri Lanka</option>
                <option value="Sudan">Sudan</option>
                <option value="Suriname">Suriname</option>
                <option value="Sweden">Sweden</option>
                <option value="Switzerland">Switzerland</option>
                <option value="Syria">Syria</option>
                <option value="Tajikistan">Tajikistan</option>
                <option value="Tanzania">Tanzania</option>
                <option value="Thailand">Thailand</option>
                <option value="Timor-Leste">Timor-Leste</option>
                <option value="Togo">Togo</option>
                <option value="Tonga">Tonga</option>
                <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                <option value="Tunisia">Tunisia</option>
                <option value="Turkey">Turkey</option>
                <option value="Turkmenistan">Turkmenistan</option>
                <option value="Tuvalu">Tuvalu</option>
                <option value="Uganda">Uganda</option>
                <option value="Ukraine">Ukraine</option>
                <option value="United Arab Emirates">United Arab Emirates</option>
                <option value="United Kingdom">United Kingdom</option>
                <option value="	United States of America">United States of America</option>
                <option value="Uruguay">Uruguay</option>
                <option value="Uzbekistan">Uzbekistan</option>
                <option value="Vanuatu">Vanuatu</option>
                <option value="Venezuela">Venezuela</option>
                <option value="Vietnam">Vietnam</option>
                <option value="Yemen">Yemen</option>
                <option value="Zambia">Zambia</option>
            </select>
            <span class="error" style="top:43px"><?php echo $worker_country_error?></span>
            <span class="arrow"><i class="fas fa-sort-down"></i></span>
        </div>
        <div class="area">
        <h4>Gender</h5>
            <div class="gend">
            <div class="gender">
            <input type="radio" id="male" name="worker_gender" value="Male">
            <label for="male">Male</label>
            </div>
            <div class="gender">
            <input type="radio" name="worker_gender" id="female" value="Female">
            <label for="female">Female</label>
            </div>
            </div>
            <span class="error err_gend"><?php echo $worker_gender_error?></span>
        </div>
        <div class="area">
            <input type="file" name="worker_img" accept="image/*" id="file">
            <button id="btn" type="button">Upload Image</button>
        </div>
        <input type="submit" value="Create"><br>
        <span class="login">Already have an account? <a href="login.php">Login Now</a></span>
        </form>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/js/all.js"></script>
    <script src="../js/Create_Login.js"></script>
    <script src="../../include_JS/normalHeader.js"></script>
</body>
</html>