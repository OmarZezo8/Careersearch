<?php
session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link rel="icon" href="../../img/logo.PNG">
    <link rel="stylesheet" href="../../include_css/normalHeader.css">
    <link rel="stylesheet" href="../css/edit.css">
</head>
<body>
    <?php
    if(isset($_SESSION['worker'])){
        include "../../Include files/Workplace_database.php";
        $worker_email=$_SESSION['workerEmail'];
        $worker_password=$_SESSION['workerPassword'];
        $sql=$conn->prepare("SELECT * FROM workers where worker_password='$worker_password' and worker_email='$worker_email'");
        $sql->execute();
        $row=$sql->fetch();
    }elseif(isset($_SESSION['workplace'])){
        header("location:../workplace/edit.php");
    }else{
        header("location:../../registration/worker/login.php");  
    }
    ?>
    <header><a href="../worker"><i class="fas fa-arrow-left"></i></a><img src="../../img/logo.PNG"></header>
    <div class="container">
        <div class="section" style="text-align:center">
            <p>Image</p>
            <button onclick="document.getElementById('imgBox').style.display='block'"><i class="far fa-edit"></i></button>
            <img src="../../Uploaded_img/<?php echo $row['worker_img'];?>">
        </div>
        <div class="section">
            <p>Name</p>
            <button onclick="document.getElementById('nameBox').style.display='block'"><i class="far fa-edit"></i></button>
            <h3><?php echo $row['worker_name'];?></h3>
        </div>
        <div class="section break">
            <p>E-mail</p>
            <button onclick="document.getElementById('emailBox').style.display='block'"><i class="far fa-edit"></i></button>
            <h3><?php echo $row['worker_email'];?></h3>
        </div>
        <div class="section break">
            <p>Career</p>
            <button onclick="document.getElementById('typeBox').style.display='block'"><i class="far fa-edit"></i></button>
            <h3><?php echo $row['worker_type'];?></h3>
        </div>
        <div class="section break">
            <p>Country</p>
            <button onclick="document.getElementById('countryBox').style.display='block'"><i class="far fa-edit"></i></button>
            <h3><?php echo $row['worker_country'];?></h3>
        </div>
        <div class="section">
            <p>Gender</p>
            <button onclick="document.getElementById('genderBox').style.display='block'"><i class="far fa-edit"></i></button>
            <h3><?php echo $row['worker_gender'];?></h3>
        </div>
        <div class="section">
            <p>Description</p>
            <button onclick="document.getElementById('descriptionBox').style.display='block'"><i class="far fa-edit"></i></button>
            <h3><?php echo $row['worker_description'];?></h3>
        </div>
    </div>
    <div class="imgBox Box" id="imgBox">
        <span class="close" onclick="document.getElementById('imgBox').style.display='none'">x</span>
        <form action="<?php $_SERVER['PHP_SELF']?>" method="post" enctype="multipart/form-data">
        <input type="file" name="Worker_img" id="img" accept="image/*">
        <button type="button" id="img_btn" onclick="document.getElementById('img').click()">Upload Image</button>
        <span class="error" id="img_worker_err"></span>
        <button type="button" id="btn" onclick="img_edit()">UPDATE</button>
        <button type="button" id="btn" onclick="dfault()">Default Image</button>
        </form>
    </div>
    <div class="nameBox Box" id="nameBox">
        <span class="close" onclick="document.getElementById('nameBox').style.display='none'">x</span>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
        <input type="text" name="Worker_name" placeholder="Name">
        <span class="error" id="name_worker_err"></span>
        <button type="button" id="btn" onclick="name_edit()">UPDATE</button>
        </form>
    </div>
    <div class="emailBox Box" id="emailBox">
        <span class="close" onclick="document.getElementById('emailBox').style.display='none'">x</span>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
        <input type="text" name="email" id="email" placeholder="E-mail">
        <span class="error" id="email_worker_err"></span>
        <button type="button" id="btn" onclick="email_edit()">UPDATE</button>
        </form>
    </div>
    <div class="typeBox Box" id="typeBox">
        <span class="close" onclick="document.getElementById('typeBox').style.display='none'">x</span>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
        <input type="text" name="Type" placeholder="Career" autocomplete="off">
        <span class="error" id="type_worker_err"></span>
        <button type="button" id="btn" onclick="type_edit()">UPDATE</button>
        </form>
    </div>
    <div class="countryBox Box" id="countryBox">
        <span class="close" onclick="document.getElementById('countryBox').style.display='none'">x</span>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
        <select name="counrty" >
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
        <span class="error" id="country_worker_err"></span>
        <button type="button" id="btn" onclick="country_edit()">UPDATE</button>
        </form>
    </div>
    <div class="genderBox Box" id="genderBox">
        <span class="close" onclick="document.getElementById('genderBox').style.display='none'">x</span>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
            <div class="gender">
                <input type="radio" id="male" name="gender" value="Male">
                <label for="male">Male</label>
            </div>
            <div class="gender">
                <input type="radio" name="gender" id="female" value="Female">  
                <label for="female">Female</label>
            </div>
        <span class="error" id="gender_worker_err"></span>
        <button type="button" id="btn" onclick="gender_edit()">UPDATE</button>
        </form>
    </div>
    <div class="descriptionBox Box" id="descriptionBox">
        <span class="close" onclick="document.getElementById('descriptionBox').style.display='none'">x</span>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
        <textarea name="description" placeholder="Description" cols="30" rows="5"></textarea>
        <span class="error" id="description_worker_err"></span>
        <button type="button" id="btn" onclick="description_edit()">UPDATE</button>
        </form>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/js/all.js"></script>
    <script src="../../include_JS/normalHeader.js"></script>
    <script src="../js/worker_edit.js"></script>
</body>
</html>