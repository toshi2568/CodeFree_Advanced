    <?php get_header(); ?>
    <main>
      <div class="main">

        <!-- fv -->
        <section class="p-plan-fv">
          <div class="p-plan-fv__bg-image">
            <picture>
              <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/plan-sp.jpg">
              <img src="<?php echo get_template_directory_uri(); ?>/img/plan.jpg" alt="ギターとPCの画像">
            </picture>
          </div>
          <div class="p-plan-fv__contents">
            <h1>プラン・料金</h1>
          </div>
        </section>

        <!-- パンくずリスト -->
        <?php get_template_part('template-parts/breadcrumbs'); ?>

        <!-- pricing -->
        <section id="pricing" class="p-plan-pricing">
          <div class="l_inner">
            <h2 class="p-plan-pricing__title">料金体系</h2>
            <div class="p-plan-pricing__structure">
              <span class="p-plan-pricing__admission">入会金 39,000円</span>
              <span class="p-plan-pricing__plus">
                <img src="<?php echo get_template_directory_uri(); ?>/img/plus.svg" alt="プラス記号">
              </span>
              <span class="p-plan-pricing__admission">月額料金</span>
            </div>
            <div class="p-plan-pricing__text">
              <p>きたむらミュージックスクールでは、個人に合わせたサポートを行う完全オーダーメイドのプランを用意しており、サポート内容により月額料金が異なります。担当者があなたに最適なプランを提案いたしますので、お気軽にお問い合わせください。※すべての料金は税込価格となります。</p>
            </div>
          </div>
        </section>

        <!-- table -->
        <section id="p-plan-table" class="p-plan-table">
          <div class="l_inner">
            <h2 class="p-plan-table__title">プラン内容・月額料金</h2>

            <div class="p-plan-table__scroll">
              <table>
                <thead>
                  <tr>
                    <th></th>
                    
                    <th>
                      <div class="th-inner">
                        ベーシック<br class="sp">プラン
                      </div>
                    </th>

                    <th class="p-plan-table__recommend">
                      <div class="th-inner">
                        <p>おすすめ</p>
                        <span>スタンダード<br class="sp">プラン</span>
                      </div>
                    </th>

                    <th>
                      <div class="th-inner">
                        プレミアム<br class="sp">プラン
                      </div>
                    </th>

                  </tr> 
                </thead>
      
                <tbody>
                  <tr class="p-plan-table__price">
                    <th>月額料金</th>
                    <td>39,000円</td>
                    <td class="p-plan-table__standard">59,000円</td>
                    <td>128,000円</td>
                  </tr>
  
                  <tr>
                    <th>マンツーマン授業</th>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle"></span>
                        <span>週１回</span>
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle p-plan-table__circle-red"></span>
                        <span>週２回</span>
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle"></span>
                        <span>無制限</span>  
                      </div>
                    </td>
                  </tr>
  
                  <tr>
                    <th>ビジネス基本講座</th>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle"></span>
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle p-plan-table__circle-red"></span>
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle"></span>
                      </div>
                    </td>
                  </tr>
  
                  <tr>
                    <th>練習ROOM利用</th>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle"></span>
                        <span>月10時間</span>
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle p-plan-table__circle-red"></span>
                        <span>月20時間</span>  
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle"></span>
                        <span>無制限</span>  
                      </div>
                    </td>
                  </tr>
  
                  <tr>
                    <th>ビジネスコンサル</th>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__dash"></span>
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle p-plan-table__circle-red"></span>
                        <span>月２回</span>  
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle"></span>
                        <span>月３回</span>  
                      </div>
                    </td>
                  </tr>
  
                  <tr>
                    <th>コミュニティ<br class="sp">参加資格</th>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__dash"></span>
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__dash"></span>
                      </div>
                    </td>
                    <td>
                      <div class="p-plan-table__cell">
                        <span class="p-plan-table__circle"></span>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- スクロールバー -->
            <div class="p-plan-table__bar">
              <span class="p-plan-table__bar-thumb"></span>
            </div>

            <div class="p-plan-table__caption">
               <p>※各サービスは１回ごとのオプション追加が可能です。詳しくは事務局までお問い合わせください。</p>
            </div>
          </div>
        </section>

        <?php get_template_part('template-parts/fix-area'); ?>

      </div>
    </main>

    <?php get_footer(); ?>

    