<?php $exclude = FALSE; ?>
<?php require 'inc/head.php'; ?>
<div class="eai-container" style="<?php echo homepage_background('homepage_intro'); ?>">
    <?php require_once('inc/header.php'); ?>
    <section class="eai-banner-section">
        <div class="container position-relative">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="eai-banner-content">
                        <h1><?php echo homepage_intro()->homepage_intro_title; ?></h1>
                        <p class="eai-paragraph"><?php echo homepage_intro()->homepage_intro_description; ?></p>
                        <form action="<?php echo URLROOT; ?>/users/register" method="post" autocomplete="off" enctype="multipart/form-data">
                            <input type="hidden" name="from_home"/>
                            <div class="form-group position-relative">
                                <input type="text" placeholder="<?php echo label('enter_your_email_address'); ?>" name="email">
                                <button class="eai-arrow"><i class="fa-solid fa-arrow-right"></i></button>
                            </div>
                        </form>
                        <p class="eai-fs-1 text"><?php echo homepage_intro()->homepage_intro_sub_description; ?></p>
                        <ul class="list-unstyled mb-0">
                            <?php foreach (homepage_intro_items() as $intro_item) { ?>
                                <li class="list">
                                    <span class="value"><?php echo $intro_item->homepage_intro_item_value; ?></span>
                                    <span class="text mb-0"><?php echo $intro_item->homepage_intro_item; ?></span>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="eai-banner-wrapper">
                        <figure class="mb-0 eai-banner-intro-image">
                            <img class="img-fluid"
                                 src="<?php echo URLROOT . '/app' . MEDIA_FOLDER . homepage_intro()->homepage_intro_image; ?>"
                                 alt="">
                        </figure>
                        <h5 data-aos="fade-in"><?php echo homepage_intro()->homepage_intro_image_text; ?></h5>
                        <figure class="mb-0 eai-banner-intro-circle-image">
                            <img class="img-fluid"
                                 src="<?php echo URLROOT . DEFAULT_IMAGES_FOLDER; ?>/homepage-banner-image.png"
                                 alt="">
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- 🔻 Inserted Pain Points Section with Matching Padding and Gradient Background -->
<section style="background: linear-gradient(to bottom, #ffcccc, rgba(255,204,204,0.2)); padding-top: 40px; padding-bottom: 40px;">
  <div style="display:flex;flex-wrap:wrap;gap:20px;padding:0 40px;"> 
    <h2 style="padding: 0 0px;">
      <strong>⚠️ You're Losing Sales Every Day Without an AIHelpTeam Chatbot</strong>
    </h2>
       <!-- left Column -->
    <div style="flex:1;min-width:300px;">
      <figure class="image image_resized image-style-align-left" style="width:100%;">
        <img src="https://aihelpteam.com/app/uploads/media/aihelpteamchatbot3.png" alt="AI Chatbot Image" style="width:100%; height:auto; border-radius:8px;">
      </figure>
    </div>
    <!-- Right Column -->
    <div style="flex:1;min-width:300px;">
      <ul style="list-style:none;padding:0;">
        <li>
          <p></p>
          <p>
            <span style="color:#212121;font-size:24px;">❌ <strong>Customers leave because no one replies fast enough — or at all</strong></span>
          </p>
          <p> 
            <span style="color:#212121;font-size:24px;">❌ <strong>You’re overwhelmed switching between WhatsApp, Instagram & Facebook — and still missing orders</strong></span>
          </p>
          <p>
            <span style="color:#212121;font-size:24px;">❌ <strong>You waste hours answering the same questions: “How much?”, “Still available?”, “How do I pay?”</strong></span>
          </p>
          <p>
            <span style="color:#212121;font-size:24px;">❌ <strong>Your competitors reply instantly — while you're still typing</strong></span>
          </p>
          <p>
            <span style="color:#212121;font-size:24px;">❌ <strong>Sales slip through the cracks because your staff forget, delay, or miscommunicate</strong></span>
          </p>
          <p>
            <span style="color:#212121;font-size:24px;">❌ <strong>You're stuck with complicated tools that don’t work — or worse, never get set up</strong></span>
          </p>
        </li>
      </ul>
    </div>
 
  </div>
  <p></p><p></p>
</section>



<?php foreach (homepage_sections() as $section) {
    load_homepage_sections($section->homepage_section, $section->homepage_section_status_id);
} ?>

<script type="text/javascript">
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src="https://aihelpteam.com/embedded/js/jo9d1v96/eai7lm3g3310h";
s1.charset="UTF-8";
s1.setAttribute("crossorigin","*");
s0.parentNode.insertBefore(s1,s0);
})();
</script>

<style>
    .testimonials-header {
        background-color: #007bff;
        color: white;
        text-align: center;
        padding: 20px;
        border-radius: 8px;
    }
    .testimonials-header h1 {
        font-family: 'Squada One', cursive;
        font-size: 40px;
        margin: 0;
    }
    .testimonials-header p {
        font-family: 'Arial', sans-serif;
        font-size: 18px;
        margin-top: 10px;
    }
</style>

<div class="testimonials-header">
    <h1>What Our Customers Are Saying</h1>
    <p>Explore how AIHelpTeam is transforming customer support with seamless and efficient service.</p>
</div>

<section class="image-grid-section">
    <div class="image-grid">
        <img src="/app/uploads/media/24_7_Assistance_at_My_Fingertips.png" alt="Customer testimonial praising AIHelpTeam's chatbot for providing efficient and quick support" style="width: 100%; height: auto; border-radius: 5px;">
        <img src="/app/uploads/media/AIHelpTeam_Chatbot_Exceeded_Expectations.png" alt="User shares their seamless experience with AIHelpTeam's responsive and helpful chatbot." style="width: 100%; height: auto; border-radius: 5px;">
        <img src="/app/uploads/media/AIHelpTeam_Solved_My_Issue_Instantly.png" alt="A customer highlights the round-the-clock availability of AIHelpTeam's customer support chatbot." style="width: 100%; height: auto; border-radius: 5px;">
        <img src="/app/uploads/media/Never_Wait_for_Support_Again.png" alt="A satisfied user expresses how AIHelpTeam's chatbot instantly resolved their query." style="width: 100%; height: auto; border-radius: 5px;">
        <img src="/app/uploads/media/Reliable_Support_Anytime_Anywhere.png" alt="Testimonial from a customer appreciating the user-friendly interface and outstanding service of AIHelpTeam." style="width: 100%; height: auto; border-radius: 5px;">
        <img src="/app/uploads/media/Efficient_and_Quick_Support.png" alt="Customer testimonial on the reliability of AIHelpTeam’s chatbot, offering support at any time and place" style="width: 100%; height: auto; border-radius: 5px;">
        <img src="/app/uploads/media/Seamless_Experience_with_AIHelpTeam.png" alt="A customer praises the simplicity and effectiveness of AIHelpTeam's chatbot for resolving their issues." style="width: 100%; height: auto; border-radius: 5px;">
        <img src="/app/uploads/media/User_Friendly_Chatbot_with_Outstanding_Service.png" alt="Customer testimonial on how AIHelpTeam’s chatbot offers fast solutions to every problem." style="width: 100%; height: auto; border-radius: 5px;">
    </div>
</section>

<style>
    .image-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        max-width: 1000px;
        margin: auto;
    }
    @media (max-width: 600px) {
        .image-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Just Bought Popup -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Just Bought Popup</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    .popup {
        position: fixed;
        bottom: 20px;
        left: 20px;
        background-color: #f8f9fa;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border-radius: 8px;
        padding: 15px;
        border: 1px solid #ccc;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease-in-out;
        width: 300px;
    }

    .popup-header {
        font-weight: bold;
        color: #007bff;
        margin-bottom: 5px;
    }

    .popup-content .name {
        font-weight: bold;
        color: #333;
    }

    .popup-content .details {
        font-size: 0.9em;
        color: #555;
    }
</style>

<div class="popup" id="popup">
    <div class="popup-header">Just Installed</div>
    <div class="popup-content">
        <div class="name" id="popupName">John Williams</div>
        <div class="details" id="popupDetails">from "Acme Corp" in Canada</div>
    </div>
</div>

<script>
const names = [
    "John Williams", "Grace Lee", "David Okoro", "Aisha Bello", "Carlos Mendes",
    "Maria Ivanova", "Kenji Tanaka", "Adewale Johnson", "Sophia Müller", "Fatima Noor",
    "Thomas Dubois", "Chinedu Obi", "Li Wei", "Nana Kwame", "Giulia Romano",
    "Ahmed El-Sayed", "Emily Thompson", "Raj Patel", "Elsa Berg", "Thabo Mokoena",
    "Yuki Nakamura", "Anna Kowalska", "James Anderson", "Lamia Rahman", "Pedro Costa",
    "Blessing Umeh", "Chang Min-ho", "Olivia Clark", "Samuel Mensah", "Isabel García"
];

const companies = [
    "Acme Corp", "TechNova", "Green Energy Ltd", "Zenith Systems", "SwiftFoods",
    "InnoSoft Solutions", "BluePeak Technologies", "AfricaLink Logistics", "GlobalNet Inc.", "SunPower Africa",
    "SmartAsia Tech", "EuroTrade GmbH", "CloudHive Labs", "NextGen Systems", "PrimeWorks",
    "Elixir BioTech", "HyperLogix", "UrbanFleet", "AgroSmart", "FastTrack Ventures",
    "Quantum Core", "BrightWave Digital", "EcoSolutions", "MediLife Group", "SkyPort Telecom",
    "TransGlobal Express", "NeoVision AI", "CoreNet Labs", "SoftNest Technologies", "NovaMed Pharma"
];

const countries = [
    "USA", "Nigeria", "Germany", "China", "Italy",
    "Japan", "France", "India", "South Africa", "Egypt",
    "Poland", "Canada", "Ghana", "Kenya", "Spain",
    "Netherlands", "Sweden", "South Korea", "Morocco", "Brazil",
    "Ukraine", "Bangladesh", "United Kingdom", "Portugal", "Tanzania",
    "Norway", "Pakistan", "Belgium", "Thailand", "Ethiopia"
];


    function showPopup() {
        const popup = document.getElementById("popup");
        const randomName = names[Math.floor(Math.random() * names.length)];
        const randomCompany = companies[Math.floor(Math.random() * companies.length)];
        const randomCountry = countries[Math.floor(Math.random() * countries.length)];

        document.getElementById("popupName").innerText = randomName;
        document.getElementById("popupDetails").innerText = `from "${randomCompany}" in ${randomCountry}`;

        popup.style.opacity = 1;
        popup.style.transform = "translateY(0)";
        setTimeout(() => {
            popup.style.opacity = 0;
            popup.style.transform = "translateY(20px)";
        }, 13000);
    }

    setInterval(showPopup, 25000);
</script>


<?php require 'inc/footer.php'; ?>
