<?php
session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Now you can create workplace account and search for workers for your workplace.">
    <title>Create WorkPlace account</title>
    <link rel="icon" href="../../img/logo.PNG">
    <link rel="stylesheet" href="../../include_css/normalHeader.css">
    <link rel="stylesheet" href="../css/Create_Login.css">
</head>
<body>
    <?php
    include "../../Include files/Workplace_database.php";
    if(isset($_SESSION['workplace'])){
        header("location:../../Accounts/workplace/");
    }elseif(isset($_SESSION['worker'])){
        header("location:../../Accounts/workplace/");
    }
    $workplace_name=$workplace_password=$workplace_email=$workplace_type=$workplace_Description=$workplace_country=$workplace_img="";
    $workplace_name_error=$workplace_password_error=$workplace_email_error=$workplace_type_error=$workplace_Description_error=$workplace_country_error=$workplace_img_error="";
    $workplace_name_clr=$workplace_password_clr=$workplace_email_clr=$workplace_type_clr=$workplace_Description_clr="";

    if($_SERVER['REQUEST_METHOD']=="POST"){
        $workplace_name=$_POST['Workplace_name'];
        $workplace_password=$_POST['Workplace_password'];
        $workplace_email=$_POST['Workplace_email'];
        $workplace_type=$_POST['Workplace_type'];
        $workplace_Description=$_POST['Workplace_Description'];
        $workplace_country=$_POST['Workplace_counrty'];
        $workplace_img=$_FILES["workplace_img"]["name"];
        $workplace_Tmp =$_FILES["workplace_img"]["tmp_name"];
        $sql=$conn->prepare("SELECT * FROM workplaces where workplace_password='$workplace_password'");
        $sql->execute();
        $rowNom=$sql->rowcount();
        $sql2=$conn->prepare("SELECT * FROM workplaces where workplace_email='$workplace_email'");
        $sql2->execute();
        $rowNom2=$sql2->rowcount();
        if(empty($workplace_name)){
            $workplace_name_error="Workplace name can't be empty";
            $workplace_name_clr="1px solid #eb0707";
        }
        if(strlen($workplace_password)<8){
            $workplace_password_error="Password can't be lessthan 8 characters";
            $workplace_password_clr="1px solid #eb0707";
        }elseif(ctype_digit($workplace_password)=="true"){
            $workplace_password_error="Password must contain at least one letter";
            $workplace_password_clr="1px solid #eb0707";  
        }elseif(ctype_alpha($workplace_password)=="true"){
            $workplace_password_error="Password must contain at least one number";
            $workplace_password_clr="1px solid #eb0707"; 
        }elseif( $rowNom > 0 ){
            $workplace_password_error="Password  is already used";
            $workplace_password_clr="1px solid #eb0707"; 
        }
        if(empty($workplace_email)){
            $workplace_email_error="Email can't be empty";
            $workplace_email_clr="1px solid #eb0707";
        }elseif(!filter_var($workplace_email, FILTER_VALIDATE_EMAIL)){
            $workplace_email_error="Invalid Email format";
            $workplace_email_clr="1px solid #eb0707";
        }elseif( $rowNom2 > 0 ){
            $workplace_email_error="Email is already used";
            $workplace_email_clr="1px solid #eb0707";
        }
        if(empty($workplace_type)){
            $workplace_type_error=" Workplace type can't be empty";
            $workplace_type_clr=" 1px solid #eb0707";
        }
        if(empty($workplace_Description)){
            $workplace_Description_error="Workplace description can't be empty";
            $workplace_Description_clr="1px solid #eb0707";
        }elseif(strlen($workplace_Description)<100 ){
            $workplace_Description_error="Workplace description can't be lessthan 100 characters ";
            $workplace_Description_clr="1px solid #eb0707";
        
       }elseif( strlen($workplace_Description)>6500){
            $workplace_Description_error="Workplace description can't be morethan 6500 characters ";
            $workplace_Description_clr="1px solid #eb0707";
       }
       if($workplace_country=="country"){
           $workplace_country_error="You must choose a country";
       }
       if(empty($workplace_img)){
           $workplace_img_error="You must choose a workplace image";
       }
       if(empty($workplace_name_error) && empty($workplace_password_error) && empty($workplace_email_error) && empty($workplace_type_error) && empty($workplace_Description_error) && empty($workplace_country_error) && empty($workplace_img_error)){
           $imgName="workplace"."_".rand(1,100000)."_".$workplace_img;
           $_SESSION['workplaceName']=$workplace_name;
           $_SESSION['workplacePassword']=$workplace_password;
           $_SESSION['workplaceEmail']=$workplace_email;
           $_SESSION['workplaceType']=$workplace_type;
           $_SESSION['workplaceDescription']=$workplace_Description;
           $_SESSION['workplaceCountry']=$workplace_country;
           $_SESSION['workplaceImg']=$imgName;
           move_uploaded_file( $workplace_Tmp ,"../../Uploaded_img/" . $imgName);
           $sql3=$conn->prepare("SELECT * FROM workplace_verify where email='$workplace_email'");
           $sql3->execute();
           $rowNom3=$sql3->rowcount();
           if($rowNom3>0){
            $sql4=$conn->prepare("DELETE FROM workplace_verify WHERE email='$workplace_email'");
            $sql4->execute();
            $code=random_int(100000, 999999);
            $stmt = $conn->prepare("INSERT INTO workplace_verify (code,email)VALUES ( :code,:email)");
                        $stmt->bindParam(':code', $code);
                        $stmt->bindParam(':email', $workplace_email);
                        $stmt->execute();
                        $to=$_SESSION['workplaceEmail'];
                        $subject="E-mail Verification";
                        $from="from:careersearch.career@gmail.com";
                        mail($to,$subject,$code,$from);
           }else{
            $code=random_int(100000, 999999);
            $stmt = $conn->prepare("INSERT INTO workplace_verify (code,email)VALUES ( :code,:email)");
                        $stmt->bindParam(':code', $code);
                        $stmt->bindParam(':email', $workplace_email);
                        $stmt->execute();
                        $to=$_SESSION['workplaceEmail'];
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
        <h1>Create WorkPlace account</h1>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post" enctype="multipart/form-data">
        <div class="area">
            <input type="text" name="Workplace_name" placeholder="Workplace name" style="border:<?php echo $workplace_name_clr?>" value="<?php echo $workplace_name?>">
            <span class="error"><?php echo $workplace_name_error;?></span>
        </div>
        <div class="area">
            <input type="password" name="Workplace_password" id="pass" placeholder="Workplace password" autocomplete="off" style="border:<?php echo $workplace_password_clr?>" value="<?php echo $workplace_password?>">
            <span class="eye" onclick="show()"><i class="fas fa-eye eye"></i></span>
            <span class="eye-slash" onclick="show()"><i class="fa-solid fa-eye-slash"></i></span>
            <span class="error"><?php echo $workplace_password_error;?></span>

        </div>
        <div class="area">
            <input type="text" name="Workplace_email" placeholder="Workplace E-mail" style="border:<?php echo $workplace_email_clr?>" value="<?php echo $workplace_email?>">
            <span class="error"><?php echo $workplace_email_error?></span>
        </div>
        <div class="area">
        <input type="text" name="Workplace_type" placeholder="Workplace type" autocomplete="off" style="border:<?php echo $workplace_type_clr?>" value="<?php echo $workplace_type?>">
        <span class="error"><?php echo $workplace_type_error?></span>

        </div>
        <div class="area">
            <textarea name="Workplace_Description" placeholder="Workplace description and available jobs" cols="30" rows="10" style="border:<?php echo $workplace_Description_clr?>" value="<?php echo $workplace_Description?>"></textarea>
        <span class="error err"><?php echo $workplace_Description_error?></span>

        </div>
        <div class="area">
            <select name="Workplace_counrty" >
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
            <span class="error" style="top:43px"><?php echo $workplace_country_error?></span>
            <span class="arrow"><i class="fas fa-sort-down"></i></span>
        </div>
        <div class="area">
            <input type="file" name="workplace_img" accept="image/*" id="file"><span class="error"><?php echo $workplace_img_error?></span>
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