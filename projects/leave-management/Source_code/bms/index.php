<?php
session_start();
error_reporting(0);


?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Login - SSB</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/js/all.min.js" crossorigin="anonymous"></script>
     
          <style>
              
a:link {
  text-decoration: none;
}

a:visited {
  text-decoration: none;
}

a:hover {
  text-decoration: none;
}

a:active {
  text-decoration: none;
    
}
              .wordart {
  font-family: Arial, sans-serif;
  font-size: 2.7em;
  font-weight: bold;
                  text-align: center;
  position: relative;
  z-index: 1;
  display: inline-block;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

.wordart.radial .text {
    background: #fff;
    background: url(data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiA/Pgo8c3ZnIHhtbG5zPSJod…BoZWlnaHQ9IjEwMSIgZmlsbD0idXJsKCNncmFkLXVjZ2ctZ2VuZXJhdGVkKSIgLz4KPC9zdmc+);
    background: -moz-radial-gradient(center, ellipse cover, #e68f8f 0%, #a2192e 100%);
    background: -webkit-gradient(radial, center center, 0px, center center, 100%, color-stop(0%, #e68f8f), color-stop(100%, #a2192e));
    background: -webkit-radial-gradient(center, ellipse cover, #e68f8f 0%, #a2192e 100%);
    background: -o-radial-gradient(center, ellipse cover, #e68f8f 0%, #a2192e 100%);
    background: -ms-radial-gradient(center, ellipse cover, #e68f8f 0%, #a2192e 100%);
    background: radial-gradient(ellipse at center, #e68f8f 0%, #a2192e 100%);
    background-clip: text;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#fffa28', endColorstr='#ec8a39', GradientType=1);
    font-family: Impact, sans-serif;
    font-weight: bold;
}
        </style>
          <style>
/* customizable snowflake styling */
.snowflake {
  color: #fff;
  font-size: 1em;
  font-family: Arial, sans-serif;
  text-shadow: 0 0 5px #fff;
}

@-webkit-keyframes snowflakes-fall{0%{top:-10%}100%{top:100%}}@-webkit-keyframes snowflakes-shake{0%,100%{-webkit-transform:translateX(0);transform:translateX(0)}50%{-webkit-transform:translateX(80px);transform:translateX(80px)}}@keyframes snowflakes-fall{0%{top:-10%}100%{top:100%}}@keyframes snowflakes-shake{0%,100%{transform:translateX(0)}50%{transform:translateX(80px)}}.snowflake{position:fixed;top:-10%;z-index:9999;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;cursor:default;-webkit-animation-name:snowflakes-fall,snowflakes-shake;-webkit-animation-duration:10s,3s;-webkit-animation-timing-function:linear,ease-in-out;-webkit-animation-iteration-count:infinite,infinite;-webkit-animation-play-state:running,running;animation-name:snowflakes-fall,snowflakes-shake;animation-duration:10s,3s;animation-timing-function:linear,ease-in-out;animation-iteration-count:infinite,infinite;animation-play-state:running,running}.snowflake:nth-of-type(0){left:1%;-webkit-animation-delay:0s,0s;animation-delay:0s,0s}.snowflake:nth-of-type(1){left:10%;-webkit-animation-delay:1s,1s;animation-delay:1s,1s}.snowflake:nth-of-type(2){left:20%;-webkit-animation-delay:6s,.5s;animation-delay:6s,.5s}.snowflake:nth-of-type(3){left:30%;-webkit-animation-delay:4s,2s;animation-delay:4s,2s}.snowflake:nth-of-type(4){left:40%;-webkit-animation-delay:2s,2s;animation-delay:2s,2s}.snowflake:nth-of-type(5){left:50%;-webkit-animation-delay:8s,3s;animation-delay:8s,3s}.snowflake:nth-of-type(6){left:60%;-webkit-animation-delay:6s,2s;animation-delay:6s,2s}.snowflake:nth-of-type(7){left:70%;-webkit-animation-delay:2.5s,1s;animation-delay:2.5s,1s}.snowflake:nth-of-type(8){left:80%;-webkit-animation-delay:1s,0s;animation-delay:1s,0s}.snowflake:nth-of-type(9){left:90%;-webkit-animation-delay:3s,1.5s;animation-delay:3s,1.5s}.snowflake:nth-of-type(10){left:25%;-webkit-animation-delay:2s,0s;animation-delay:2s,0s}.snowflake:nth-of-type(11){left:65%;-webkit-animation-delay:4s,2.5s;animation-delay:4s,2.5s}
</style>
    
    </head>
   
    <div class="snowflakes" aria-hidden="true">
  <div class="snowflake">
  ❅
  </div>
  <div class="snowflake">
  ❆
  </div>
  <div class="snowflake">
  ❅
  </div>
  <div class="snowflake">
  ❆
  </div>
  <div class="snowflake">
  ❅
  </div>
  <div class="snowflake">
  ❆
  </div>
  <div class="snowflake">
    ❅
  </div>
  <div class="snowflake">
    ❆
  </div>
  <div class="snowflake">
    ❅
  </div>
  <div class="snowflake">
    ❆
  </div>
  <div class="snowflake">
    ❅
  </div>
  <div class="snowflake">
    ❆
  </div>
</div>
    <body  style="background-image:url(assets/img/imgbg.png);">
        <div id="layoutAuthentication" >
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                          <div  class="row justify-content-center my-1" style="padding-top:50px;">
                               <img src="assets/img/bmslogo.png" width="125" height="150">
                            </div>
                         <div  class="row justify-content-center">
                            <h3 class="text-center font-weight-bold my-3">
                                  <b><font color="white" size='6px'>INFORMATION MANAGEMENT SYSTEM</font></b>
                                  <br><b><font color="white">SRI SANGAMITTA GIRLS' NATIONAL SCHOOL, MATALE</font></b>
                                  <br><b><font color="white">ශ්‍රී සංඝමිත්තා බාලිකා ජාතික පාසල, මාතලේ</font></b></h3>
                         
                            </div>
                         
                        <div class="row justify-content-center">
                           
                            <div class="col-lg-3">
                                <a href="WMS">
                                <div class="card shadow-lg border-0 rounded-lg mt-4">
<!--                                    <div class="card-header wordart radial"><h3 class="text-center font-weight-light my-4">WMSDSM</h3></div>-->
                                    <div class="card-header wordart radial"><span class="text">WMS</span></div>
<!--                                    <div class="card-body" style="background-color:#ff9082">-->
                                   <div class="card-body" style="background-color:#c1c5c9">
                                      
                                    </div>
                                </div>
                                         </a>
                            </div>
                       
                            
                          <div class="col-lg-3">
                                <a href="IMS">
                                <div class="card shadow-lg border-0 rounded-lg mt-4">
                                     <div class="card-header wordart radial"><span class="text">IMS</span></div>
                                      <div class="card-body" style="background-color:#c1c5c9">
                                    </div>
                                </div>
                                    </a>
                            </div>
    <!--                          <div class="col-lg-3">
                                <a href="#">
                                <div class="card shadow-lg border-0 rounded-lg mt-4">
                                     <div class="card-header wordart radial"><span class="text">#</span></div>
                                      <div class="card-body" style="background-color:#c1c5c9">
                                    </div>
                                </div>
                                    </a>
                            </div> 
-->                            
                            
                        </div>
                        <br>
                    </div>
                </main>
            </div>

        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        
    </body>
</html>
