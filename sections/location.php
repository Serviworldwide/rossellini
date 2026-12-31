<!-- Location & Hours Section -->
<section id="location" class="location-section section-padding">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><?php echo $config['locations']['title']; ?></h2>
            <p class="section-subtitle">Find us on South Atlantic Avenue, a short walk from the beach.</p>
        </div>

        <!-- Bento Box Grid -->
        <div class="bento-grid">
            <!-- Large Map Box -->
            <div class="bento-box bento-map">
                <iframe src="<?php echo $config['locations']['mapEmbed']; ?>" width="100%" height="100%"
                    style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- Address Box -->
            <div class="bento-box bento-address">
                <div class="bento-icon">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <h3>Address</h3>
                <p><?php echo $restaurant['address']['street']; ?><br>
                    <?php echo $restaurant['address']['city']; ?>, <?php echo $restaurant['address']['state']; ?>
                    <?php echo $restaurant['address']['zip']; ?></p>
                <a href="https://www.google.com/maps/dir/?api=1&amp;destination=136%20S%20Atlantic%20Ave%2C%20Daytona%20Beach%2C%20FL%2032118"
                    class="bento-link" target="_blank" rel="noopener">
                    Get Directions <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <!-- Hours Box -->
            <div class="bento-box bento-hours">
                <div class="bento-icon">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <h3>Hours</h3>
                <div class="hours-bento" style="max-height: 180px; overflow-y: auto; padding-right: 5px;">
                    <?php
                    foreach ($restaurant['hours'] as $day => $hours):
                        ?>
                        <div class="hours-row-bento">
                            <span><?php echo ucfirst(substr($day, 0, 3)); ?></span>
                            <span><?php echo $hours; ?></span>
                        </div>
                    <?php
                    endforeach;
                    ?>
                </div>
            </div>

            <!-- Contact Box -->
            <div class="bento-box bento-contact">
                <div class="bento-icon">
                    <i class="bi bi-telephone-fill"></i>
                </div>
                <h3>Contact</h3>
                <p>
                    <a href="tel:<?php echo str_replace(['(', ')', ' ', '-'], '', $restaurant['phone']); ?>"><?php echo $restaurant['phone']; ?></a>
                </p>
            </div>
        </div>
    </div>
</section>

