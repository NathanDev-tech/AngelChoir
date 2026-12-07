<?php
$vnDays  = ['Chủ nhật','Thứ hai','Thứ ba','Thứ tư','Thứ năm','Thứ sáu','Thứ bảy'];
$nextEv  = $upcoming_events[0] ?? null;
?>
<style>
/* ═══════════════════════════════ HOME ══════════════════════════════ */
/* Hero */
.hero{position:relative;overflow:hidden;background:#06111F;padding:5rem 0 0;display:flex;flex-direction:column}
.hero-bg-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.6;pointer-events:none;user-select:none}
.hero-scrim{position:absolute;inset:0;background:linear-gradient(180deg,rgba(6,17,31,.5) 0%,rgba(6,17,31,.7) 55%,rgba(6,17,31,.95) 100%);pointer-events:none}
.hero-body{position:relative;z-index:2;max-width:1120px;margin:0 auto;padding:0 1.5rem 5.5rem;text-align:center;display:flex;flex-direction:column;align-items:center}
.hero-logo-ring{width:88px;height:88px;border-radius:50%;padding:4px;background:linear-gradient(135deg,rgba(244,190,94,.7),rgba(244,190,94,.15));margin-bottom:1.5rem;box-shadow:0 16px 40px rgba(0,0,0,.45),0 0 0 8px rgba(244,190,94,.08)}
.hero-logo-ring img{width:100%;height:100%;border-radius:50%;object-fit:cover}
.hero-eyebrow{display:inline-flex;align-items:center;gap:.5rem;padding:.38rem 1rem;background:rgba(244,190,94,.12);border:1px solid rgba(244,190,94,.3);border-radius:99px;font-size:.68rem;font-weight:700;color:#F4BE5E;letter-spacing:.1em;text-transform:uppercase;margin-bottom:1.35rem}
.hero-eyebrow svg{width:12px;height:12px}
.hero-title{font-family:'Playfair Display',serif;font-size:clamp(2.4rem,5.5vw,4.25rem);font-weight:800;color:#fff;line-height:1.08;margin-bottom:1.1rem;text-shadow:0 4px 24px rgba(0,0,0,.5)}
.hero-title .accent{background:linear-gradient(135deg,#F9D98C 0%,#DDA13B 55%,#F4BE5E 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.hero-sub{font-size:1.05rem;color:rgba(255,255,255,.75);line-height:1.75;max-width:570px;margin-bottom:2.25rem}
.hero-cta{display:flex;gap:.875rem;justify-content:center;flex-wrap:wrap}
.next-pill{margin-top:1.75rem;display:inline-flex;align-items:center;gap:.8rem;padding:.5rem 1.1rem;background:rgba(255,255,255,.07);border:1px solid rgba(244,190,94,.25);border-radius:99px;color:rgba(255,255,255,.88);font-size:.82rem;flex-wrap:wrap;justify-content:center}
.next-pill .dot{width:7px;height:7px;border-radius:50%;background:#F4BE5E;box-shadow:0 0 0 4px rgba(244,190,94,.22);flex-shrink:0}
.next-pill strong{color:#F4BE5E}

/* Quick Bar */
.qbar-outer{max-width:1120px;margin:-40px auto 0;padding:0 1.5rem;position:relative;z-index:10}
.qbar{background:#fff;border:1px solid #E8EAED;border-radius:16px;box-shadow:0 20px 44px -10px rgba(8,17,38,.14);display:grid;grid-template-columns:repeat(4,1fr);overflow:hidden}
.qbar-cell{display:flex;align-items:center;gap:.9rem;padding:1.2rem 1.35rem;border-right:1px solid #F1F3F5;transition:background .15s}
.qbar-cell:last-child{border-right:none}
.qbar-cell:hover{background:#FAFBFC}
.qi{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.qi svg{width:20px;height:20px}
.qt strong{display:block;font-size:.9rem;font-weight:700;color:#0F172A}
.qt span{display:block;font-size:.75rem;color:#64748B;margin-top:2px}

/* Home body */
.hbody{max-width:1120px;margin:0 auto;padding:3rem 1.5rem 2rem}

/* ── CHOIR BANNER ─────────────────────────────────── */
.choir-banner-section{margin-bottom:2.5rem}
.choir-banner-section .cb-title{font-family:'Playfair Display',serif;font-size:1.35rem;font-weight:700;color:#0F172A;margin-bottom:1rem;display:flex;align-items:center;gap:.625rem}
.choir-banner-section .cb-title svg{width:22px;height:22px;color:#D97706}
.choir-banner-img{width:100%;border-radius:16px;overflow:hidden;position:relative;box-shadow:0 20px 48px -8px rgba(8,17,38,.2);border:1px solid rgba(244,190,94,.18)}
.choir-banner-img img{width:100%;height:auto;display:block;min-height:200px;object-fit:cover}
.choir-banner-img .banner-caption{position:absolute;bottom:0;left:0;right:0;padding:1.25rem 1.75rem;background:linear-gradient(0deg,rgba(6,11,24,.88) 0%,transparent 100%);display:flex;align-items:flex-end;justify-content:space-between;gap:1rem;flex-wrap:wrap}
.choir-banner-img .banner-caption h3{font-family:'Playfair Display',serif;font-size:1.25rem;font-weight:700;color:#fff;line-height:1.3}
.choir-banner-img .banner-caption p{font-size:.8rem;color:rgba(255,255,255,.65);margin-top:.25rem}
.choir-banner-img .banner-caption .voice-row{display:flex;gap:.5rem;flex-wrap:wrap}
.voice-pill{display:inline-flex;align-items:center;gap:.35rem;padding:.3rem .75rem;border-radius:99px;font-size:.72rem;font-weight:700;border:1px solid rgba(255,255,255,.18);color:rgba(255,255,255,.9);background:rgba(255,255,255,.1);backdrop-filter:blur(6px)}

/* 2-col cards */
.two-col{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:2.5rem}

/* Event row */
.ev-row{display:flex;align-items:center;gap:1rem;padding:.9rem .75rem;margin:0 -.75rem;border-bottom:1px solid #F1F5F9;cursor:pointer;transition:background .12s;border-radius:10px;text-align:left;width:calc(100% + 1.5rem)}
.ev-row:last-child{border-bottom:none}
.ev-row:hover{background:#F8FAFC}
.ev-dblock{min-width:54px;padding:.5rem .4rem;background:#F1F5F9;border:1px solid #E2E8F0;border-radius:11px;text-align:center;flex-shrink:0;transition:all .12s}
.ev-row:hover .ev-dblock{background:#1E3A8A;border-color:#1E3A8A}
.ev-dblock .ed{display:block;font-size:1.4rem;font-weight:800;color:#1E3A8A;line-height:1}
.ev-dblock .em{display:block;font-size:.62rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:.04em;margin-top:3px}
.ev-row:hover .ev-dblock .ed{color:#fff}
.ev-row:hover .ev-dblock .em{color:#F4BE5E}
.ev-inf{flex:1;min-width:0}
.ev-inf .et{display:flex;align-items:center;gap:.4rem;margin-bottom:.3rem;flex-wrap:wrap}
.ev-inf h4{font-size:.9rem;font-weight:700;color:#0F172A;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ev-inf p{font-size:.76rem;color:#64748B;display:flex;align-items:center;gap:.35rem;flex-wrap:wrap;margin-top:2px}
.ev-inf p svg{width:12px;height:12px}
.ev-arr svg{width:15px;height:15px;color:#CBD5E1;transition:transform .12s}
.ev-row:hover .ev-arr svg{transform:translateX(3px);color:#1E3A8A}

/* Ann row */
.an-row{display:block;padding:.95rem .75rem;margin:0 -.75rem;border-bottom:1px solid #F1F5F9;border-radius:10px;transition:background .12s}
.an-row:last-child{border-bottom:none}
.an-row:hover{background:#F8FAFC}
.an-meta{display:flex;align-items:center;gap:.45rem;margin-bottom:.38rem;flex-wrap:wrap}
.an-meta time{font-size:.7rem;color:#94A3B8;margin-left:auto}
.an-row h4{font-size:.9rem;font-weight:700;color:#0F172A;margin-bottom:.25rem}
.an-row p{font-size:.8rem;color:#475569;line-height:1.55;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}

/* CTA Banner */
.cta-wrap{margin-top:2.5rem;border-radius:18px;overflow:hidden;position:relative;background:#060E23;border:1px solid rgba(244,190,94,.22);box-shadow:0 20px 48px -8px rgba(8,17,38,.25)}
.cta-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.85;pointer-events:none}
.cta-scrim{position:absolute;inset:0;background:linear-gradient(135deg,rgba(6,13,31,.88) 0%,rgba(14,27,66,.72) 100%);pointer-events:none}
.cta-inner{position:relative;z-index:2;display:grid;grid-template-columns:1fr auto;gap:2rem;align-items:center;padding:2.5rem 2.75rem}
.cta-inner h3{font-family:'Playfair Display',serif;font-size:1.65rem;font-weight:700;color:#fff;margin-bottom:.6rem;line-height:1.25}
.cta-inner p{font-size:.88rem;color:rgba(255,255,255,.72);line-height:1.65;max-width:520px;margin-bottom:1.1rem}
.cta-voices{display:flex;gap:.5rem;flex-wrap:wrap}
.cta-pill{display:inline-flex;align-items:center;gap:.35rem;padding:.3rem .75rem;border-radius:99px;font-size:.75rem;font-weight:700;border:1px solid rgba(255,255,255,.18);color:rgba(255,255,255,.88);background:rgba(255,255,255,.08)}
.cta-actions{display:flex;flex-direction:column;gap:.65rem;min-width:200px}

/* Modal */
.ev-modal-overlay{display:none;position:fixed;inset:0;background:rgba(6,13,31,.72);backdrop-filter:blur(6px);z-index:1000;align-items:center;justify-content:center;padding:1rem}
.ev-modal-overlay.open{display:flex}
.ev-modal{background:#fff;border-radius:18px;width:100%;max-width:520px;max-height:88vh;overflow-y:auto;box-shadow:0 32px 80px rgba(0,0,0,.35);animation:modalIn .2s ease}
@keyframes modalIn{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
.ev-modal-head{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid #F1F5F9;position:sticky;top:0;background:#fff;z-index:5;border-radius:18px 18px 0 0}
.ev-modal-head h4{font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:#0F172A}
.ev-modal-close{width:32px;height:32px;border-radius:8px;background:#F1F5F9;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#64748B;transition:background .12s}
.ev-modal-close:hover{background:#E2E8F0}
.ev-modal-close svg{width:16px;height:16px}
.ev-modal-body{padding:1.35rem 1.5rem}
.ev-modal-meta{display:flex;flex-wrap:wrap;gap:.625rem;margin-bottom:1.1rem}
.ev-modal-meta span{display:flex;align-items:center;gap:.35rem;font-size:.8rem;color:#475569}
.ev-modal-meta svg{width:14px;height:14px;color:#94A3B8}
.ev-song-grid{display:grid;grid-template-columns:auto 1fr;gap:.45rem .875rem;font-size:.85rem;margin-top:.5rem}
.ev-song-grid dt{color:#94A3B8;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;padding-top:2px;white-space:nowrap}
.ev-song-grid dd{color:#1E293B;font-weight:500;margin:0}
.ev-song-grid dd.empty{color:#CBD5E1;font-style:italic;font-weight:400}

/* Responsive */
@media(max-width:1024px){.two-col{grid-template-columns:1fr}}
@media(max-width:960px){.qbar{grid-template-columns:repeat(2,1fr)}.qbar-cell:nth-child(2){border-right:none}.qbar-cell:nth-child(1),.qbar-cell:nth-child(2){border-bottom:1px solid #F1F3F5}}
@media(max-width:768px){.hero{padding:3.5rem 0 0}.hero-body{padding-bottom:3.5rem}.qbar-outer{margin-top:-24px}.hbody{padding-top:2.25rem}.cta-inner{grid-template-columns:1fr;padding:2rem 1.5rem}.cta-actions{flex-direction:row;flex-wrap:wrap;min-width:auto}.choir-banner-img .banner-caption{flex-direction:column;align-items:flex-start}}
@media(max-width:540px){.qbar{grid-template-columns:1fr}.qbar-cell{border-right:none;border-bottom:1px solid #F1F3F5}.qbar-cell:last-child{border-bottom:none}.two-col{grid-template-columns:1fr}}
</style>

<!-- ═══════════════════ HERO ═══════════════════ -->
<section class="hero" aria-label="Ca Đoàn Thiên Thần">
  <img src="/assets/images/hero-sanctuary.svg" alt="" class="hero-bg-img" aria-hidden="true"
       onerror="this.style.opacity=0"/>
  <div class="hero-scrim" aria-hidden="true"></div>
  <div class="hero-body">
    <div class="hero-logo-ring">
      <img src="/assets/logo.png" alt="Logo Ca Đoàn Thiên Thần"
           onerror="this.closest('.hero-logo-ring').style.display='none'"/>
    </div>
    <div class="hero-eyebrow">
      <i data-lucide="church"></i>
      Giáo xứ Bắc Hòa &nbsp;·&nbsp; Giáo hạt Phú Thịnh &nbsp;·&nbsp; Giáo phận Xuân Lộc
    </div>
    <h1 class="hero-title">Ca Đoàn <span class="accent">Thiên Thần</span></h1>
    <p class="hero-sub">
      Hiệp thông phụng sự Thiên Chúa qua âm nhạc và thánh ca phụng vụ,<br/>
      dưới sự bảo trợ của Ba Tổng Lãnh Thiên Thần Gabriel, Michael và Raphael.
    </p>
    <div class="hero-cta">
      <a href="/lich"     class="btn btn-gold btn-lg"><i data-lucide="calendar-days"></i> Xem lịch hát lễ</a>
      <a href="/gia-nhap" class="btn btn-glass btn-lg"><i data-lucide="music-4"></i> Đăng ký gia nhập</a>
    </div>
    <?php if ($nextEv):
      $nextDt = new DateTime($nextEv['starts_at']); ?>
      <div class="next-pill">
        <span class="dot" aria-hidden="true"></span>
        Sắp diễn ra: <strong><?= htmlspecialchars($nextEv['title']) ?></strong>
        <span>·</span>
        <span><?= $nextDt->format('H:i · d/m/Y') ?></span>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ═══════════════ QUICK BAR ═══════════════════ -->
<div class="qbar-outer">
  <div class="qbar">
    <div class="qbar-cell">
      <div class="qi" style="background:#FEF3C7;color:#D97706"><i data-lucide="music"></i></div>
      <div class="qt"><strong>Tập hát hàng tuần</strong><span>Thứ Bảy · 19:00</span></div>
    </div>
    <div class="qbar-cell">
      <div class="qi" style="background:#EFF6FF;color:#1E3A8A"><i data-lucide="church"></i></div>
      <div class="qt"><strong>Thánh lễ Chúa Nhật</strong><span>05:00 &amp; 09:00</span></div>
    </div>
    <div class="qbar-cell">
      <div class="qi" style="background:#ECFDF5;color:#065F46"><i data-lucide="users"></i></div>
      <div class="qt">
        <strong><?= !empty($member_count) ? htmlspecialchars((string)$member_count).' Ca viên' : '4 Bè Hòa Ca' ?></strong>
        <span>Soprano · Alto · Tenor · Bass</span>
      </div>
    </div>
    <div class="qbar-cell">
      <div class="qi" style="background:#F5F3FF;color:#6D28D9"><i data-lucide="map-pin"></i></div>
      <div class="qt"><strong>Nhà thờ Bắc Hòa</strong><span>Xuân Lộc, Đồng Nai</span></div>
    </div>
  </div>
</div>

<!-- ═══════════════ BODY ═══════════════════ -->
<div class="hbody">

  <!-- ── CHOIR BANNER (ảnh sáng tạo trung tâm) ── -->
  <div class="choir-banner-section">
    <div class="cb-title">
      <i data-lucide="sparkles"></i>
      Ca Đoàn Thiên Thần trong thánh đường
    </div>
    <div class="choir-banner-img">
      <img src="/assets/images/choir-banner.svg" alt="Ca Đoàn Thiên Thần hát trong thánh đường — kính màu, nến sáng, nốt nhạc"
           loading="lazy"/>
      <div class="banner-caption">
        <div>
          <h3>✝ Laudate Dominum in Chordis et Organo</h3>
          <p>Hát ngợi khen Chúa bằng đàn dây và phong cầm · Tv 150</p>
        </div>
        <div class="voice-row">
          <span class="voice-pill" style="border-color:rgba(236,72,153,.35);color:#F9A8D4">Soprano</span>
          <span class="voice-pill" style="border-color:rgba(139,92,246,.35);color:#C4B5FD">Alto</span>
          <span class="voice-pill" style="border-color:rgba(59,130,246,.35);color:#93C5FD">Tenor</span>
          <span class="voice-pill" style="border-color:rgba(16,185,129,.35);color:#6EE7B7">Bass</span>
        </div>
      </div>
    </div>
  </div>

  <!-- ── 2-COL: Lịch sắp tới + Thông báo ── -->
  <div class="two-col">

    <!-- Lịch -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <div class="icon-wrap" style="background:#EFF6FF;color:#1E3A8A"><i data-lucide="calendar-days"></i></div>
          Lịch sắp tới
        </div>
        <a href="/lich" class="btn btn-ghost btn-xs" style="color:#1E3A8A">
          Xem tất cả <i data-lucide="arrow-right"></i>
        </a>
      </div>
      <div class="card-body" style="padding:.5rem 1.5rem">
        <?php if (empty($upcoming_events)): ?>
          <div class="empty-state" style="padding:2rem 1rem;margin:.5rem 0">
            <div class="empty-icon"><i data-lucide="calendar-x"></i></div>
            <h4>Chưa có lịch sắp tới</h4>
            <p>Ban Điều Hành chưa cập nhật lịch tập hoặc phụng vụ.</p>
          </div>
        <?php else: ?>
          <?php foreach ($upcoming_events as $ev):
            $dt = new DateTime($ev['starts_at']);
            $isLit = $ev['kind'] === 'liturgy';
            $payload = htmlspecialchars(json_encode([
              'title'    => $ev['title'],
              'kind'     => $isLit ? 'Phụng vụ' : 'Tập hát',
              'time'     => $vnDays[(int)$dt->format('w')].', '.$dt->format('H:i · d/m/Y'),
              'location' => $ev['location'] ?? '',
              'notes'    => $ev['notes'] ?? '',
              'is_lit'   => $isLit,
              'songs'    => [
                'Nhập Lễ'          => $ev['entrance']   ?? '',
                'Đáp Ca'           => $ev['psalm']      ?? '',
                'Tung Hô Tin Mừng' => $ev['alleluia']   ?? '',
                'Dâng Lễ'          => $ev['offertory']  ?? '',
                'Hiệp Lễ'          => $ev['communion']  ?? '',
                'Kết Lễ'           => $ev['recessional'] ?? '',
              ],
            ], JSON_UNESCAPED_UNICODE), ENT_QUOTES);
          ?>
            <button type="button" class="ev-row" onclick='openEvModal(<?= $payload ?>)'>
              <div class="ev-dblock">
                <span class="ed"><?= $dt->format('d') ?></span>
                <span class="em">Th<?= $dt->format('m') ?></span>
              </div>
              <div class="ev-inf">
                <div class="et">
                  <span class="badge <?= $isLit?'badge-navy':'badge-green' ?>"><?= $isLit?'Phụng vụ':'Tập hát' ?></span>
                  <span style="font-size:.72rem;color:#94A3B8"><?= $vnDays[(int)$dt->format('w')] ?></span>
                </div>
                <h4><?= htmlspecialchars($ev['title']) ?></h4>
                <p><i data-lucide="clock"></i><?= $dt->format('H:i') ?><?= $ev['location']?' · '.htmlspecialchars($ev['location']):'' ?></p>
              </div>
              <div class="ev-arr"><i data-lucide="chevron-right"></i></div>
            </button>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div class="card-footer" style="text-align:center">
        <a href="/lich" class="btn btn-outline btn-sm w-full"><i data-lucide="calendar-days"></i> Xem toàn bộ lịch</a>
      </div>
    </div>

    <!-- Thông báo -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <div class="icon-wrap" style="background:#FFFBEB;color:#D97706"><i data-lucide="bell"></i></div>
          Thông báo
          <?php if (($unread_count ?? 0) > 0): ?>
            <span class="badge badge-red" style="font-size:.62rem"><?= $unread_count ?> mới</span>
          <?php endif; ?>
        </div>
        <a href="/hop-thu" class="btn btn-ghost btn-xs" style="color:#1E3A8A">
          Xem tất cả <i data-lucide="arrow-right"></i>
        </a>
      </div>
      <div class="card-body" style="padding:.5rem 1.5rem">
        <?php if (empty($announcements)): ?>
          <div class="empty-state" style="padding:2rem 1rem;margin:.5rem 0">
            <div class="empty-icon"><i data-lucide="bell-off"></i></div>
            <h4>Chưa có thông báo</h4>
            <p>Ban Điều Hành chưa gửi thông báo nào.</p>
          </div>
        <?php else: ?>
          <?php foreach ($announcements as $ann): ?>
            <div class="an-row">
              <div class="an-meta">
                <?php if ($ann['pinned']): ?><span class="badge badge-gold" style="font-size:.6rem"><i data-lucide="pin" style="width:9px;height:9px"></i> Ghim</span><?php endif; ?>
                <?php if (!empty($session_user['user_id']) && empty($ann['is_read'])): ?><span class="badge badge-blue" style="font-size:.6rem">Mới</span><?php endif; ?>
                <time><?= date('d/m/Y', strtotime($ann['published_at'])) ?></time>
              </div>
              <h4><?= htmlspecialchars($ann['title']) ?></h4>
              <p><?= htmlspecialchars(mb_substr($ann['body'], 0, 130)) ?><?= mb_strlen($ann['body'])>130?'…':'' ?></p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <div class="card-footer" style="text-align:center">
        <a href="/hop-thu" class="btn btn-outline btn-sm w-full"><i data-lucide="bell"></i> Mở hộp thư</a>
      </div>
    </div>
  </div>

  <!-- ── CTA BANNER ── -->
  <div class="cta-wrap">
    <img src="/assets/images/sacred-music-banner.svg" alt="" class="cta-bg" aria-hidden="true"
         onerror="this.style.display='none'"/>
    <div class="cta-scrim" aria-hidden="true"></div>
    <div class="cta-inner">
      <div>
        <h3>🎶 Bạn muốn tham gia Ca Đoàn Thiên Thần?</h3>
        <p>Ca Đoàn luôn chào đón những tâm hồn yêu âm nhạc phụng vụ. Chúng tôi có 4 bè giọng — phù hợp với mọi giọng hát, từ nữ cao đến nam trầm.</p>
        <div class="cta-voices">
          <span class="cta-pill"><i data-lucide="mic" style="width:12px;height:12px"></i> Soprano</span>
          <span class="cta-pill"><i data-lucide="mic" style="width:12px;height:12px"></i> Alto</span>
          <span class="cta-pill"><i data-lucide="mic" style="width:12px;height:12px"></i> Tenor</span>
          <span class="cta-pill"><i data-lucide="mic" style="width:12px;height:12px"></i> Bass</span>
        </div>
      </div>
      <div class="cta-actions">
        <?php if (!empty($session_user['user_id'])): ?>
          <a href="/gia-nhap"   class="btn btn-gold btn-lg"><i data-lucide="file-text"></i> Nộp đơn tham gia</a>
          <a href="/don-cua-toi" class="btn btn-glass btn-sm">Xem đơn của tôi</a>
        <?php else: ?>
          <a href="/register?redirect=/gia-nhap" class="btn btn-gold btn-lg"><i data-lucide="user-plus"></i> Tạo tài khoản</a>
          <a href="/login?redirect=/gia-nhap"    class="btn btn-glass btn-sm">Đã có tài khoản</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

</div><!-- /.hbody -->

<!-- ═══════════ EVENT MODAL ═══════════ -->
<div class="ev-modal-overlay" id="evModalOverlay" onclick="if(event.target===this)closeEvModal()">
  <div class="ev-modal" role="dialog" aria-modal="true" aria-labelledby="evModalTitle">
    <div class="ev-modal-head">
      <h4 id="evModalTitle">Chi tiết lịch</h4>
      <button class="ev-modal-close" onclick="closeEvModal()" aria-label="Đóng">
        <i data-lucide="x"></i>
      </button>
    </div>
    <div class="ev-modal-body" id="evModalBody"></div>
  </div>
</div>

<script>
function openEvModal(ev) {
  const overlay = document.getElementById('evModalOverlay');
  const title   = document.getElementById('evModalTitle');
  const body    = document.getElementById('evModalBody');
  title.textContent = ev.title;
  let html = `<div class="ev-modal-meta">
    <span class="badge ${ev.is_lit?'badge-navy':'badge-green'}">${ev.kind}</span>
    <span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>${ev.time}</span>
    ${ev.location?`<span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>${ev.location}</span>`:''}
  </div>`;
  if (ev.notes) html += `<p style="font-size:.85rem;color:#475569;line-height:1.6;margin-bottom:1rem;white-space:pre-wrap">${ev.notes}</p>`;
  if (ev.is_lit && ev.songs) {
    const filled = Object.entries(ev.songs).filter(([,v]) => v);
    if (filled.length) {
      html += `<div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#94A3B8;margin-bottom:.625rem;display:flex;align-items:center;gap:.35rem"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>Phiếu bài hát</div>
      <dl class="ev-song-grid">`;
      Object.entries(ev.songs).forEach(([k,v]) => {
        html += `<dt>${k}</dt><dd class="${v?'':'empty'}">${v||'—'}</dd>`;
      });
      html += '</dl>';
    }
  }
  body.innerHTML = html;
  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
  lucide.createIcons();
}
function closeEvModal() {
  document.getElementById('evModalOverlay').classList.remove('open');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if(e.key==='Escape') closeEvModal(); });
</script>
