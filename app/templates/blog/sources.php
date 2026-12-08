<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<div class="blog-evidence">
  <aside class="blog-warning" aria-labelledby="medical-disclaimer" tabindex="0">
    <h2 id="medical-disclaimer">Медицинский дисклеймер</h2>
    <p>Материал носит справочный характер и не заменяет осмотр, диагностику и назначения врача. Метод помощи и препараты подбирают после оценки состояния пациента.</p>
    <h3>Противопоказания</h3>
    <p>Единого списка для всех капельниц и лекарств нет. Ограничения зависят от процедуры, конкретного препарата, дозы и состояния пациента.</p>
    <ul>
      <li><strong>Аллергия или непереносимость:</strong> сообщите врачу о реакциях на лекарства. Препарат с противопоказанным компонентом не применяют.</li>
      <li><strong>Сердце, почки, печень и отёки:</strong> при тяжёлых заболеваниях этих органов, нарушении водного баланса или ограничении жидкости врач отдельно оценивает безопасность инфузии и необходимость стационара.</li>
      <li><strong>Беременность, кормление грудью, эпилепсия, диабет, перенесённая травма головы и другие хронические болезни:</strong> эти сведения влияют на выбор препарата и тактику. Сообщите также обо всех принимаемых лекарствах и других веществах.</li>
      <li><strong>Осложнённая абстиненция:</strong> судороги, галлюцинации, спутанность сознания, выраженная дрожь, потеря сознания или нестабильные жизненные показатели могут требовать неотложной помощи и госпитализации.</li>
    </ul>
    <p class="blog-warning__emergency"><strong>Сразу звоните 103 или 112</strong> при потере сознания, судорогах, галлюцинациях, спутанности сознания, нарушении дыхания или боли в груди.</p>
    <a href="tel:103" aria-label="Позвонить в скорую помощь по номеру 103">103</a>
    <a href="tel:112" aria-label="Позвонить в экстренные службы по номеру 112">112</a>
  </aside>
  <?php if ($article['sources']): ?>
  <section class="blog-sources">
    <div class="blog-sources__heading">
      <h2 id="blog-sources">Источники</h2>
      <small><?= count($article['sources']) ?></small>
    </div>
    <ol>
      <?php foreach ($article['sources'] as $i => $source): ?>
        <li id="source-<?= $i + 1 ?>" tabindex="-1">
          <a class="source-main" href="<?= blogEscape($source['url']) ?>" target="_blank" rel="noopener noreferrer">
            <span aria-hidden="true"><?= $i + 1 ?></span>
            <span><?= blogEscape($source['title']) ?><small><?= blogEscape($source['host']) ?></small></span>
            <img src="<?= blogEscape($source['favicon']) ?>" alt="" width="20" height="20" loading="lazy">
          </a>
          <?php foreach ($source['links'] ?? [] as $link): ?>
            <a class="source-extra" href="<?= blogEscape($link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= blogEscape($link['title']) ?></a>
          <?php endforeach ?>
        </li>
      <?php endforeach ?>
    </ol>
  </section>
  <?php endif ?>
</div>
