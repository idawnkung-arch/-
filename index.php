<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>📖 อ่านนิทานออนไลน์</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{

font-family:'Kanit',sans-serif;

background:linear-gradient(135deg,#6dd5fa,#2980b9);

min-height:100vh;

overflow-x:hidden;

}

/* Header */

.header{

text-align:center;

padding:25px;

color:#fff;

}

.header h1{

font-weight:600;

margin-bottom:8px;

}

/* Swiper */

.swiper{

width:min(95%,1100px);

height:88vh;

margin:auto;

padding:30px 0;

}

/* Page */

.swiper-slide{

background:#fff;

border-radius:20px;

display:flex;

flex-direction:column;

justify-content:center;

align-items:center;

padding:20px;

box-shadow:0 20px 40px rgba(0,0,0,.25);

transform-style:preserve-3d;

transition:.5s;

}

.swiper-slide-active{

transform:scale(1.02);

}

/* Image */

.story-img{

width:100%;

height:65%;

object-fit:contain;

border-radius:15px;

box-shadow:0 10px 25px rgba(0,0,0,.25);

transition:.5s;

}

.swiper-slide-active .story-img{

transform:scale(1.03);

}

/* Text */

.story-text{

margin-top:20px;

text-align:center;

font-size:22px;

line-height:1.8;

color:#333;

}

.story-text h3{

margin-bottom:12px;

font-weight:600;

}

/* File */

.file-name{

margin-top:15px;

font-size:14px;

color:#888;

}

/* Navigation */

.swiper-button-next,
.swiper-button-prev{

color:#fff;

font-weight:bold;

}

.swiper-pagination-bullet{

background:#fff;

opacity:.6;

}

.swiper-pagination-bullet-active{

opacity:1;

}

/* Footer */

.footer{

text-align:center;

padding:20px;

color:#fff;

}

/* Tablet */

@media(max-width:992px){

.story-text{

font-size:20px;

}

}

/* Mobile */

@media(max-width:768px){

.swiper{

height:92vh;

}

.story-img{

height:55%;

}

.story-text{

font-size:18px;

}

.header h1{

font-size:30px;

}

}

/* Small Mobile */

@media(max-width:480px){

.swiper{

height:95vh;

}

.story-img{

height:50%;

}

.story-text{

font-size:17px;

line-height:1.6;

}

.header h1{

font-size:25px;

}

.header h5{

font-size:15px;

}

}

</style>

</head>

<body>

<div class="header">

<h1>📖 นิทานก่อนนอน</h1>

<h5>เลื่อนเพื่ออ่านทีละหน้า</h5>

</div>

<div class="swiper">

<div class="swiper-wrapper">

<?php

$story=[

1=>[
"text"=>"กาลครั้งหนึ่ง มีเด็กน้อยคนหนึ่งอาศัยอยู่ในหมู่บ้านเล็ก ๆ",
"image"=>"Photo/page1.jpg.png"
],

2=>[
"text"=>"เด็กน้อยมีความฝันอยากเป็นนักผจญภัย",
"image"=>"Photo/page2.jpg.png"
],

3=>[
"text"=>"วันหนึ่งเขาพบแผนที่ลึกลับในห้องใต้หลังคา",
"image"=>"Photo/page3.jpg"
],

4=>[
"text"=>"แผนที่พาเขาเข้าสู่ป่ามหัศจรรย์",
"image"=>"Photo/page4.jpg"
],

5=>[
"text"=>"เขาได้พบกระต่ายพูดได้",
"image"=>"Photo/page5.jpg"
],

6=>[
"text"=>"กระต่ายพาไปยังน้ำตกแห่งสายรุ้ง",
"image"=>"Photo/page6.jpg"
],

7=>[
"text"=>"ที่นั่นมีหีบสมบัติซ่อนอยู่",
"image"=>"Photo/page7.jpg"
],

8=>[
"text"=>"แต่ต้องตอบปริศนาให้ถูก",
"image"=>"Photo/page8.jpg"
],

9=>[
"text"=>"เด็กน้อยใช้สติปัญญาจนผ่านด่าน",
"image"=>"Photo/page9.jpg"
],

10=>[
"text"=>"หีบสมบัติเปิดออกพร้อมแสงสว่าง",
"image"=>"Photo/page10.jpg"
],

11=>[
"text"=>"ด้านในไม่มีทองคำ แต่เป็นหนังสือแห่งความรู้",
"image"=>"Photo/page11.jpg"
],

12=>[
"text"=>"เขาเริ่มอ่านจนเข้าใจโลกมากขึ้น",
"image"=>"Photo/page12.jpg"
],

13=>[
"text"=>"เด็กน้อยแบ่งปันความรู้ให้ทุกคน",
"image"=>"Photo/page13.jpg"
],

14=>[
"text"=>"หมู่บ้านจึงเต็มไปด้วยความสุข",
"image"=>"Photo/page14.jpg"
],

15=>[
"text"=>"นิทานเรื่องนี้สอนว่า ความรู้คือสมบัติที่มีค่าที่สุด",
"image"=>"Photo/page15.jpg"
]

];

foreach($story as $page=>$item){

?>

<div class="swiper-slide">

<img src="<?=$item['image']?>"
class="story-img"
alt="Page <?=$page?>">

<div class="story-text">

<h3>หน้า <?=$page?></h3>

<?=$item['text']?>

<div class="file-name">



</div>

</div>

</div>

<?php } ?>

</div>

<div class="swiper-button-next"></div>

<div class="swiper-button-prev"></div>

<div class="swiper-pagination"></div>

</div>

<div class="footer">

Copyright © <?=date("Y")?> Story Book

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>

new Swiper(".swiper",{

loop:false,

grabCursor:true,

centeredSlides:true,

slidesPerView:1,

effect:"coverflow",

speed:900,

coverflowEffect:{

rotate:15,

stretch:0,

depth:250,

modifier:1,

scale:0.92,

slideShadows:true

},

pagination:{

el:".swiper-pagination",

clickable:true

},

navigation:{

nextEl:".swiper-button-next",

prevEl:".swiper-button-prev"

}

});

</script>

</body>
</html>