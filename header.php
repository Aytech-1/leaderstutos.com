<?php include 'alert.php'?>

<header  class= "animated fadeInDown">
    <div class="header-top">
        <div class="top-header-inner">
            <div class="contact-back-div">
                <div class="contact-div">
                    <i class="bi-envelope"></i>
                    <span>info@leaderstutor.com</span>
                </div>
                <div class="contact-div">
                    <i class="bi-telephone"></i>
                    <span> +(234) 708 701 3232</span>
                </div>
            </div>

            <div class="social-media-div">
               <div class="icon-div" title="telephone"><i class="bi-telephone"> </i></div>
               <div class="icon-div" title="whatsapp"><i class="bi-whatsapp"></i></div>
               <div class="icon-div" title="facebook"><i class="bi-facebook"></i></div>
               <div class="icon-div" title="instagram"><i class="bi-instagram"></i></div>
               <div class="icon-div" title="linkedIn"><i class="bi-linkedIn"></i></div>
            </div>

            <button class="top-mobile-btn" title="My Account"> <i class= "bi-person"></i> My Account</button>
        </div>
    </div>

    <div class="header-bottom">
        <div class="header-bottom-inner">
            <div class="logo-div">
                <a href="<?php echo $websiteUrl?>" title="Home Page">
                    <img src="<?php echo $websiteUrl?>/all-images/images/logo.png" alt="<?php echo $appName?> Logo">
                </a> 
            </div>

            <nav>
                <ul>
                    <a href="<?php echo $websiteUrl ?>" title="Home Page">
                        <li <?php if ($websiteAutoUrl=="$websiteUrl/") {?> class="active" <?php }?>> Home</li>
                    </a>        
                    <a href="<?php echo $websiteUrl ?>/#" title="How it Works" class="display-none">
                        <li <?php if ($websiteAutoUrl=="$websiteUrl/how-it-works") {?> class="active" <?php }?>> How it Works</li>
                    </a>
                    <a href="<?php echo $websiteUrl ?>/#" title="Tutorial">
                        <li <?php if ($websiteAutoUrl=="$websiteUrl/tutorial") {?> class="active" <?php }?>> <i class="bi-plus"></i>Tutorial</li>
                    </a>
                    <a href="<?php echo $websiteUrl ?>/#" title="Our Agents">
                        <li <?php if ($websiteAutoUrl=="$websiteUrl/our-agents") {?> class="active" <?php }?>> Our Agents</li>
                    </a>
                    <a href="<?php echo $websiteUrl ?>/#" title="Our Partner">
                        <li class="disp-none <?php if ($websiteAutoUrl=="$websiteUrl/our-partner") {?> active <?php }?>"> Our Partner</li>
                    </a>
                    <a href="<?php echo $websiteUrl ?>/#" title="FAQ" class="display-none">
                        <li <?php if ($websiteAutoUrl=="$websiteUrl/faq") {?> class= "active" <?php }?>> FAQ</li>
                    </a>
                    <a href="<?php echo $websiteUrl ?>/#" title="Contact Us" class="display-none">
                        <li <?php if ($websiteAutoUrl=="$websiteUrl/contact-us") {?> class="active" <?php }?>> Contact Us</li>
                    </a>

                    <li id="readMore" class="read-more-li">
                        <i  class="bi-plus" ></i> Read More
                        <ul class="animated fadeIn">
                            <div class="sub-nav-div">
                                <a href="<?php echo $websiteUrl ?>/#" title="How it Works">
                                    <li class="li"> How it Works</li>
                                </a>
                                <a href="<?php echo $websiteUrl ?>/#" title="Our Partner">
                                    <li class="li"> Our Partner</li>
                                </a>
                                <a href="<?php echo $websiteUrl ?>/#" title="Contact Us">
                                    <li class="li"> Contact Us</li>
                                </a>
                            </div>
                        </ul>
                    </li>
                </ul>
                <a href="<?php echo $websiteUrl ?>/login" title="My account">
                    <button class="btn account"><i class= "bi-person"></i> My Account</button>
                </a>
                <button class="btn menu" title="Menu"> <i class= "bi-list"></i></button>
            </nav>
           
        </div>
    </div>
</header >