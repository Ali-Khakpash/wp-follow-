<?php

/**

 * Template Name: Dashboard

 */

/* 🚫 Disable all cache for this page */
nocache_headers();
define('DONOTCACHEPAGE', true);
define('DONOTCACHEOBJECT', true);
define('DONOTCACHEDB', true);

get_header();

?>



<main class="wp-block-group rtl-page" dir="rtl" style="padding:40px 20px;">

  <div class="wp-block-group" style="width:100%; max-width:800px; margin:auto;">

    <h1 style="text-align:center;">📊 داشبورد <span style="color:#e63946;">آنفالو یاب اینستاگرام</span></h1>

    <p style="text-align:center;">
        <span></span>
    </p>



    <?php if ( ! is_user_logged_in() ) : ?>

      <p style="text-align:center; color:red;">⚠ لطفاً وارد حساب کاربری خود شوید.</p>

    <?php else: ?>



      <!-- نمایش تاریخچه آنفالوئرها -->

      <div style="margin-bottom:30px;">

        <h3>📜 تاریخچه آنفالوئرها</h3>

        <?php

          $history = get_user_meta( get_current_user_id(), 'ig_unfollowers_history', true );

          if ( ! empty( $history ) && is_array( $history ) ) {

              echo '<ul>';

              foreach ( array_reverse( $history ) as $item ) {

                  echo '<li>' . esc_html( $item['username'] ) . ' — <small>' . esc_html( $item['timestamp'] ) . '</small></li>';

              }

              echo '</ul>';

          } else {

              echo '<p>هیچ آنفالوئری ثبت نشده است.</p>';

          }

        ?>

      </div>



      <div class="wp-block-group upload-box" style="border:2px dashed #0073aa; padding:20px; border-radius:8px; text-align:center;">

        <p>📥 فایل ZIP خروجی اینستاگرام خود را انتخاب کنید:</p>

        <input type="file" id="igFile" accept=".zip" />

        <button id="processBtn">بارگذاری و تحلیل فایل</button>

      </div>



      <div id="output" style="margin-top:30px;"></div>



      <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

      <script>

      document.getElementById('processBtn').addEventListener('click', async function () {

          const input = document.getElementById('igFile');

          const file = input.files[0];

          if (!file) {

              alert("لطفاً یک فایل ZIP انتخاب کنید.");

              return;

          }



          document.getElementById('output').innerHTML = "<p>⏳ در حال پردازش فایل...</p>";

          console.log("📥 در حال خواندن فایل ZIP...");



          try {

              const zip = new JSZip();

              const arrayBuffer = await file.arrayBuffer();

              const contents = await zip.loadAsync(arrayBuffer);



              const jsonFile = contents.file(/followers_1\.json$/i)[0];

              if (!jsonFile) {

                  document.getElementById('output').innerHTML = '❌ فایل followers_1.json پیدا نشد!';

                  return;

              }



              const jsonText = await jsonFile.async('string');

              const data = JSON.parse(jsonText);

              const followers = data.map(item => item.string_list_data?.[0]?.value).filter(Boolean);



              // ارسال فالوئرها به AJAX برای ذخیره و مقایسه

              const formData = new FormData();

              formData.append('action', 'compare_followers');

              formData.append('followers', JSON.stringify(followers));

              formData.append('_ajax_nonce', '<?php echo wp_create_nonce("compare_followers_nonce"); ?>');



              const response = await fetch('<?php echo admin_url("admin-ajax.php"); ?>', {

                  method: 'POST',

                  body: formData

              });



              const result = await response.json();

              if (result.success) {

                  const { unfollowers, new_followers } = result.data;



                  let html = `<p> <span> </span> </p>`;

                  html += `<h3> افرادی که شما را آنفالو کردند:(${unfollowers.length})</h3>`;

                  html += unfollowers.length ? `<ul>${unfollowers.map(u => `<li>${u}</li>`).join('')}</ul>` : '<p>🚀 آنفالوئی وجود ندارد.</p>';

                  

                  //html += `<h3>📈 فالوئرهای جدید (${new_followers.length})</h3>`;

                  //html += new_followers.length ? `<ul>${new_followers.map(u => `<li>${u}</li>`).join('')}</ul>` : '<p>➕ فالوئر جدیدی وجود ندارد.</p>';



                  document.getElementById('output').innerHTML = html;

              } else {

                  document.getElementById('output').innerHTML = '❌ ' + result.data;

              }



          } catch (err) {

              console.error(err);

              document.getElementById('output').innerHTML = '❌ خطا در پردازش فایل!';

          }

      });

      </script>



    <?php endif; ?>

  </div>

</main>



<?php get_footer(); ?>

