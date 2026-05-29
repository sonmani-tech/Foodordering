<section id="aboutus-section" class="aboutus-area home-aboutus">

    <?php
        $aboutus_image = get_theme_mod('aboutus_image'); 
        $aboutus_image2 = get_theme_mod('aboutus_image2'); 
    ?>
	<div class="<?php if(esc_attr(get_theme_mod('fresh_food_restaurant_aboutus_section_width','Box Width')) == 'Full Width'){ ?>container-fluid pd-0 <?php } elseif(esc_attr(get_theme_mod('fresh_food_restaurant_aboutus_section_width','Box Width')) == 'Box Width'){ ?> container <?php }?>">
        
        <div class="row m-0">  
            <div class="imgbx"> 
                <div class="abtimg">              
                    <?php 
                        if(!empty($aboutus_image)){
                            echo '<img alt="'. esc_html(get_the_title()) .'" src="'.esc_url($aboutus_image).'"  />';
                        }else{
                            echo '<img src="'.get_template_directory_uri().'/assets/images/abtl1.png" />';
                        }
                    ?>
                </div>	
    		</div>

            <div class="abtdetail">
                <div class="detailbxinn">
                    <div class="abt-dbx">
                        <h2><?php echo esc_html(get_theme_mod('aboutus_title', 'DISCOVER THE BOLD AND SPICYO TASTES OF THAT CUISINE')); ?></h2>
                    </div>
                    <div class="abt-box">
                        <?php echo esc_html(get_theme_mod('aboutus_description', 'Lacus sed turpis tincidunt id. Nulla at volutpat diam ut venenatis tellus. Dolor sit amet consectetur adipiscing facilisis leo.')); ?>     
                    </div>
                    <div class=" abt-btn">
                        <a class="l_more" href="<?php echo esc_url(get_theme_mod('aboutus_aboutusbtn_link')); ?>">
                            <?php esc_html_e('ABOUT US','fresh-food-restaurant'); ?>
                        </a>
                    </div>
                </div>
                <div class="abtimg2">              
                    <?php 
                        if(!empty($aboutus_image2)){
                            echo '<img alt="'. esc_html(get_the_title()) .'" src="'.esc_url($aboutus_image2).'"  />';
                        }else{
                            echo '<img src="'.get_template_directory_uri().'/assets/images/abtl2.png" />';
                        }
                    ?>
                </div>	
            </div>
            
            <div class="clearfix"></div>
        </div>
    </div>
</section>
