<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?><main id="content">
      <section class="doctors doctors--page" aria-labelledby="doctors-title">
        <nav class="doctors__breadcrumbs" aria-label="Хлебные крошки">
          <ol class="doctors__breadcrumbs-list">
            <li class="doctors__breadcrumbs-item">
              <a class="doctors__breadcrumbs-link" href="/">Главная</a>
            </li>
            <li class="doctors__breadcrumbs-item">
              <span class="doctors__breadcrumbs-current">Специалисты клиники</span>
            </li>
          </ol>
        </nav>

        <h1 class="doctors__title" id="doctors-title">
          Специалисты <span class="title-accent">клиники</span>
        </h1>

        <ul class="doctors__grid">
                    <li>
            <article id="paramonov-sergey-vladimirovich" class="doctor-profile doctor-profile--full">
              <a class="doctor-profile__media" href="/vrachi/paramonov-sergey-vladimirovich/" aria-label="Профиль — Парамонов Сергей Владимирович">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/paramonov-sergey-vladimirovich.webp"
                  alt="Парамонов Сергей Владимирович"
                  width="768"
                  height="1024"
                  fetchpriority="high"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/paramonov-sergey-vladimirovich/">Парамонов Сергей Владимирович</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--stethoscope doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Главный врач</span>
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>
                      Образование
                    </span>
                    <span class="doctor-profile__meta-value">Среднее профессиональное (лечебное дело)</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--target doctor-profile__meta-icon" aria-hidden="true"></span>
                      Специализация
                    </span>
                    <span class="doctor-profile__meta-value">Главный врач</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--lightbulb doctor-profile__meta-icon" aria-hidden="true"></span>
                      Повышение квалификации
                    </span>
                    <span class="doctor-profile__meta-value">Нет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>
                      Опыт работы
                    </span>
                    <span class="doctor-profile__meta-value">14&nbsp;лет (с&nbsp;2012&nbsp;года) в наркологии и психиатрии</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--check-circle doctor-profile__meta-icon" aria-hidden="true"></span>
                      Профессиональные навыки
                    </span>
                    <span class="doctor-profile__meta-value">Сбор жалоб и анамнеза, оценка физического и психического статуса пациента, инструментальная диагностика, купирование острых состояний, подбор медикаментозной терапии</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--aid doctor-profile__meta-icon" aria-hidden="true"></span>
                      Какие услуги оказывает
                    </span>
                    <span class="doctor-profile__meta-value">Оказание экстренной и неотложной помощи: купирование абстинентного синдрома, детоксикационная терапия, лечение острых интоксикаций, купирование металкогольных психозов на догоспитальном этапе, запретительные процедуры, мотивационное консультирование</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['paramonov-sergey-vladimirovich'])) {
                $authored = $blogSelections['paramonov-sergey-vladimirovich'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>
          <li>
            <article id="beskova-anastasiya" class="doctor-profile doctor-profile--full">
              <a class="doctor-profile__media" href="/vrachi/beskova-anastasiya/" aria-label="Профиль — Бескова Анастасия Дмитриевна">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/beskova-anastasiya.webp"
                  alt="Врач психиатр-нарколог Бескова Анастасия Дмитриевна"
                  width="448"
                  height="448"
                  loading="lazy"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/beskova-anastasiya/">Бескова Анастасия Дмитриевна</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--stethoscope doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Врач психиатр-нарколог, психиатр</span>
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--user doctor-profile__meta-icon" aria-hidden="true"></span>
                      Дата рождения
                    </span>
                    <span class="doctor-profile__meta-value">16&nbsp;августа&nbsp;1999&nbsp;г.</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>
                      Образование
                    </span>
                    <span class="doctor-profile__meta-value">Высшее, специалитет — лечебное дело (ИвГМА, 2023&nbsp;г.); ординатура — психиатрия-наркология (ИвГМУ, 2026&nbsp;г.); первичная переподготовка — психиатрия (ИвГМУ, 2026&nbsp;г.)</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--target doctor-profile__meta-icon" aria-hidden="true"></span>
                      Специализация
                    </span>
                    <span class="doctor-profile__meta-value">Врач психиатр-нарколог, психиатр</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--lightbulb doctor-profile__meta-icon" aria-hidden="true"></span>
                      Повышение квалификации
                    </span>
                    <span class="doctor-profile__meta-value">Нет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>
                      Опыт работы
                    </span>
                    <span class="doctor-profile__meta-value">6&nbsp;лет, из них 2 по специальности «психиатр-нарколог»</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--check-circle doctor-profile__meta-icon" aria-hidden="true"></span>
                      Профессиональные навыки
                    </span>
                    <span class="doctor-profile__meta-value">Сбор жалоб и анамнеза, оценка физического и психического статуса пациента, инструментальная диагностика, купирование острых состояний, подбор медикаментозной терапии, психотерапевтическая помощь, профилактика рецидивов</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--aid doctor-profile__meta-icon" aria-hidden="true"></span>
                      Какие услуги оказывает
                    </span>
                    <span class="doctor-profile__meta-value">Оказание экстренной и неотложной помощи: купирование абстинентного синдрома, детоксикационная терапия, лечение острых интоксикаций, купирование металкогольных психозов на догоспитальном этапе, запретительные процедуры, мотивационное консультирование</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['beskova-anastasiya'])) {
                $authored = $blogSelections['beskova-anastasiya'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>
          <li>
            <article id="morozov-ruslan" class="doctor-profile doctor-profile--full">
              <a class="doctor-profile__media" href="/vrachi/morozov-ruslan/" aria-label="Профиль — Морозов Руслан Антонович">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/morozov-ruslan.webp"
                  alt="Врач психиатр-нарколог Морозов Руслан Антонович"
                  width="448"
                  height="448"
                  loading="lazy"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/morozov-ruslan/">Морозов Руслан Антонович</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--aid doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Врач психиатр-нарколог</span>
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--user doctor-profile__meta-icon" aria-hidden="true"></span>
                      Дата рождения
                    </span>
                    <span class="doctor-profile__meta-value">21.05.2002</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--target doctor-profile__meta-icon" aria-hidden="true"></span>
                      Специализация
                    </span>
                    <span class="doctor-profile__meta-value">Врач психиатр-нарколог</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>
                      Образование
                    </span>
                    <span class="doctor-profile__meta-value">Среднее профессиональное (медицинское)</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--lightbulb doctor-profile__meta-icon" aria-hidden="true"></span>
                      Повышение квалификации
                    </span>
                    <span class="doctor-profile__meta-value">Регулярное прохождение курсов усовершенствования кадров, изучение современных методов дезинтоксикационной терапии и оказания неотложной наркологической помощи</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>
                      Опыт работы
                    </span>
                    <span class="doctor-profile__meta-value">С&nbsp;2022&nbsp;года</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--check-circle doctor-profile__meta-icon" aria-hidden="true"></span>
                      Профессиональные навыки
                    </span>
                    <span class="doctor-profile__meta-value">Проведение инфузионной терапии любой сложности, контроль витальных показателей (АД, пульс, сатурация, ЭКГ, глюкометрия), экстренное купирование тяжёлых состояний и абстиненции</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--aid doctor-profile__meta-icon" aria-hidden="true"></span>
                      Какие услуги оказывает
                    </span>
                    <span class="doctor-profile__meta-value">Безопасное выведение из запоя (на дому и амбулаторно); купирование алкогольного абстинентного синдрома; медикаментозное кодирование и противорецидивная терапия; снятие похмельного синдрома и общая детоксикация организма</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['morozov-ruslan'])) {
                $authored = $blogSelections['morozov-ruslan'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>
<li>
            <article id="golev" class="doctor-profile">
              <a class="doctor-profile__media" href="/vrachi/golev/" aria-label="Профиль — Голев Сергей Михайлович">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/golev.webp"
                  alt="Голев Сергей Михайлович, психиатр-нарколог"
                  width="448"
                  height="448"
                  fetchpriority="high"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/golev/">Голев Сергей Михайлович</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--stethoscope doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Психиатр-нарколог</span>
                </p>
                <p class="doctor-profile__bio">
                  Специализируется на выездной детоксикации и купировании тяжёлой абстиненции на дому.
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>Образование</span>
                    <span class="doctor-profile__meta-value">Ивановская государственная медицинская академия</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>Опыт работы</span>
                    <span class="doctor-profile__meta-value">21&nbsp;год</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>Научная степень</span>
                    <span class="doctor-profile__meta-value">Кандидат медицинских наук</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['golev'])) {
                $authored = $blogSelections['golev'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>

          <li>
            <article id="kotomkin" class="doctor-profile">
              <a class="doctor-profile__media" href="/vrachi/kotomkin/" aria-label="Профиль — Котомкин Сергей Леонидович">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/kotomkin.webp"
                  alt="Котомкин Сергей Леонидович, психиатр-нарколог"
                  width="448"
                  height="448"
                  loading="lazy"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/kotomkin/">Котомкин Сергей Леонидович</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--stethoscope doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Психиатр-нарколог</span>
                </p>
                <p class="doctor-profile__bio">
                  Ведёт пациентов с длительными запоями и подбирает схемы кодирования после стабилизации.
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>Образование</span>
                    <span class="doctor-profile__meta-value">Ярославский государственный медицинский университет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>Опыт работы</span>
                    <span class="doctor-profile__meta-value">18&nbsp;лет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>Научная степень</span>
                    <span class="doctor-profile__meta-value">Кандидат медицинских наук</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['kotomkin'])) {
                $authored = $blogSelections['kotomkin'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>

          <li>
            <article id="shustov" class="doctor-profile">
              <a class="doctor-profile__media" href="/vrachi/shustov/" aria-label="Профиль — Шустов Игорь Иванович">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/shustov.webp"
                  alt="Шустов Игорь Иванович, психиатр-нарколог"
                  width="448"
                  height="448"
                  loading="lazy"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/shustov/">Шустов Игорь Иванович</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--stethoscope doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Психиатр-нарколог</span>
                </p>
                <p class="doctor-profile__bio">
                  Консультирует родственников и помогает мягко мотивировать пациента на лечение.
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>Образование</span>
                    <span class="doctor-profile__meta-value">Ивановская государственная медицинская академия</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>Опыт работы</span>
                    <span class="doctor-profile__meta-value">16&nbsp;лет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--check-circle doctor-profile__meta-icon" aria-hidden="true"></span>Квалификация</span>
                    <span class="doctor-profile__meta-value">Высшая квалификационная категория</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['shustov'])) {
                $authored = $blogSelections['shustov'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>

          <li>
            <article id="maevskaya" class="doctor-profile">
              <a class="doctor-profile__media" href="/vrachi/maevskaya/" aria-label="Профиль — Маевская Александра Владимировна">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/maevskaya.webp"
                  alt="Маевская Александра Владимировна, фельдшер-нарколог"
                  width="448"
                  height="448"
                  loading="lazy"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/maevskaya/">Маевская Александра Владимировна</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--aid doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Фельдшер-нарколог</span>
                </p>
                <p class="doctor-profile__bio">
                  Готовит и проводит детоксикационные капельницы в составе выездной бригады.
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>Образование</span>
                    <span class="doctor-profile__meta-value">Ивановский медицинский колледж</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>Опыт работы</span>
                    <span class="doctor-profile__meta-value">12&nbsp;лет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--target doctor-profile__meta-icon" aria-hidden="true"></span>Специализация</span>
                    <span class="doctor-profile__meta-value">Выездная наркологическая помощь</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['maevskaya'])) {
                $authored = $blogSelections['maevskaya'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>

          <li>
            <article id="uferev" class="doctor-profile">
              <a class="doctor-profile__media" href="/vrachi/uferev/" aria-label="Профиль — Юферев Кирилл Александрович">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/uferev.webp"
                  alt="Юферев Кирилл Александрович, фельдшер-нарколог"
                  width="448"
                  height="448"
                  loading="lazy"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/uferev/">Юферев Кирилл Александрович</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--aid doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Фельдшер-нарколог</span>
                </p>
                <p class="doctor-profile__bio">
                  Специализируется на стабилизации состояния при острой интоксикации и абстиненции.
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>Образование</span>
                    <span class="doctor-profile__meta-value">Кинешемский медицинский колледж</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>Опыт работы</span>
                    <span class="doctor-profile__meta-value">10&nbsp;лет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--target doctor-profile__meta-icon" aria-hidden="true"></span>Специализация</span>
                    <span class="doctor-profile__meta-value">Экстренная помощь при интоксикации</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['uferev'])) {
                $authored = $blogSelections['uferev'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>

          <li>
            <article id="leontieva" class="doctor-profile">
              <a class="doctor-profile__media" href="/vrachi/leontieva/" aria-label="Профиль — Леонтьева Анна Сергеевна">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/leontieva.webp"
                  alt="Леонтьева Анна Сергеевна, медицинская сестра"
                  width="448"
                  height="448"
                  loading="lazy"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/leontieva/">Леонтьева Анна Сергеевна</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--heart doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Медицинская сестра</span>
                </p>
                <p class="doctor-profile__bio">
                  Сопровождает пациентов в стационаре и контролирует процедуры во время лечения.
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>Образование</span>
                    <span class="doctor-profile__meta-value">Ивановский медицинский колледж</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>Опыт работы</span>
                    <span class="doctor-profile__meta-value">11&nbsp;лет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--target doctor-profile__meta-icon" aria-hidden="true"></span>Специализация</span>
                    <span class="doctor-profile__meta-value">Стационарный уход и процедуры</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['leontieva'])) {
                $authored = $blogSelections['leontieva'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>

          <li>
            <article id="mihelson" class="doctor-profile">
              <a class="doctor-profile__media" href="/vrachi/mihelson/" aria-label="Профиль — Михельсон Ольга Александровна">
                <img
                  class="doctor-profile__image"
                  src="../assets/images/doctors/mihelson.webp"
                  alt="Михельсон Ольга Александровна, медицинская сестра"
                  width="448"
                  height="448"
                  loading="lazy"
                  decoding="async"
                >
              </a>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/mihelson/">Михельсон Ольга Александровна</a></span>
                <p class="doctor-profile__role">
                  <span class="icon icon--heart doctor-profile__role-icon" aria-hidden="true"></span>
                  <span>Медицинская сестра</span>
                </p>
                <p class="doctor-profile__bio">
                  Ведёт постпроцедурное наблюдение и поддержку пациентов после детоксикации на дому.
                </p>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>Образование</span>
                    <span class="doctor-profile__meta-value">Ярославский медицинский колледж</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>Опыт работы</span>
                    <span class="doctor-profile__meta-value">10&nbsp;лет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label"><span class="icon icon--target doctor-profile__meta-icon" aria-hidden="true"></span>Специализация</span>
                    <span class="doctor-profile__meta-value">Патронаж и наблюдение на дому</span>
                  </li>
                </ul>
              </div>
            </article>
            <?php if (!empty($blogSelections['mihelson'])) {
                $authored = $blogSelections['mihelson'];
                require __DIR__ . '/../blog/authored.php';
            } ?>
          </li>
        </ul>
      </section>

      <section class="consult-banner" aria-labelledby="consult-banner-title">
        <div class="consult-banner__card">
          <div class="consult-banner__content">
            <p class="consult-banner__badge">
              <span class="icon icon--clock-countdown consult-banner__badge-icon" aria-hidden="true"></span>
              Круглосуточно на связи
            </p>
            <span class="consult-banner__title" id="consult-banner-title">
              <span class="consult-banner__title-line">Получите</span>
              <span class="consult-banner__title-line title-accent">бесплатную консультацию</span>
            </span>
            <a
              class="button button--consult" href="tel:+79881421432"
            >
              <span>Позвонить врачу</span>
              <span class="button__arrow">
                <span class="icon icon--arrow" aria-hidden="true"></span>
              </span>
            </a>
          </div>

          <div class="consult-banner__media">
            <img
              class="consult-banner__photo"
              src="../assets/images/cta/doctor-glasses.webp"
              alt="Парамонов Сергей Владимирович, главный врач клиники"
              width="556"
              height="525"
              loading="lazy"
              decoding="async"
            >
          </div>

          <div class="consult-banner__lines" aria-hidden="true">
            <img
              class="consult-banner__lines-img"
              src="../assets/images/cta/lines.png"
              alt=""
              width="1200"
              height="200"
              loading="lazy"
              decoding="async"
            >
          </div>
        </div>
      </section>

      <section class="locations" aria-labelledby="locations-title">
        <div class="locations__intro">
          <h2 class="locations__title" id="locations-title">
            <span class="title-accent">Где</span> мы находимся
          </h2>
          <p class="locations__lead">
            Клиника «Свой нарколог» в Иваново и партнёрская площадка в Ярославле
          </p>
        </div>

        <div class="locations__grid">
          <ul class="locations__cards">
            <li>
              <article class="location-card">
                <span class="location-card__badge">Мы здесь</span>
                <span class="location-card__title">ООО «Свой нарколог»</span>
                <p class="location-card__address">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                  <span>Иваново, ул. Жиделёва, 21, лит.&nbsp;А</span>
                </p>
              </article>
            </li>
            <li>
              <article class="location-card">
                <span class="location-card__badge location-card__badge--partner">Партнёр</span>
                <span class="location-card__title">ООО «Доверие+»</span>
                <p class="location-card__address">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                  <span>Ярославль, ул. Свердлова, 25г</span>
                </p>
              </article>
            </li>
          </ul>

          <div class="locations__map">
            <iframe
              class="locations__frame"
              title="Клиника Свой нарколог на карте — Иваново, ул. Жиделёва, 21"
              src="https://yandex.ru/map-widget/v1/?ll=40.9682%2C57.0102&amp;z=16&amp;l=map&amp;pt=40.9682%2C57.0102%2Cpm2rdm"
              width="560"
              height="400"
              allowfullscreen
              loading="lazy"
            ></iframe>
          </div>
        </div>
      <?php require __DIR__ . '/../components/location-details.php'; ?>
</section>

    </main>