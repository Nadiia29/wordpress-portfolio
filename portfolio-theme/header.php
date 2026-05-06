<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    
    <nav class="site-nav">
        <div class="nav-container">
            <h3><a href="<?php echo home_url(); ?>" style="text-decoration: none; color: #333;">Nadiia Poshtova</a></h3>
            <ul class="nav-links">
                <li><a href="#about">About</a></li>
                <li><a href="#experience">Experience</a></li> 
                <li><a href="#skills">Skills</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#contact" class="btn-talk">Let's Talk</a></li>
            </ul>
        </div>
    </nav>
    
    <main>