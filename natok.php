<?php
$target_url = "https://your-redirect-link.com"; // যেখানে ইউজারকে পাঠাতে চান
$youtube_url = "https://www.youtube.com/watch?v=VIDEO_ID"; // যার প্রিভিউ দেখাতে চান
$image_url = "https://your-site.com/image.jpg"; // যে ছবি প্রিভিউতে দেখাবে

// চেক করা হচ্ছে এটি ফেসবুক বা মেসেঞ্জারের ক্রলার কি না
if (strpos($_SERVER['HTTP_USER_AGENT'], 'facebookexternalhit') !== false || 
    strpos($_SERVER['HTTP_USER_AGENT'], 'Facebot') !== false) {
    ?>
    <html>
    <head>
        <title>আপনার নাটকের টাইটেল</title>
        <meta property="og:title" content="মনের বয়স ১৬ | Mosharraf Karim" />
        <meta property="og:description" content="5 Million+ Views" />
        <meta property="og:image" content="<?php echo $image_url; ?>" />
        <meta property="og:url" content="<?php echo $youtube_url; ?>" />
        <meta property="og:type" content="video.other" />
    </head>
    <body></body>
    </html>
    <?php
} else {
    // সাধারণ ইউজার হলে তাকে রিডাইরেক্ট করে দেওয়া হবে
    header("Location: " . $target_url);
    exit;
}
?>
