# Serve Display — Changelog

## v1.5.3 (2026-12-17)

### 🐛 Bug Fixes
- **[Sound] `_unlockAudio` listeners ค้างหลัง unlock** — click/touchstart/keydown listeners ยังคงอยู่ตลอดอายุหน้าแม้ AudioContext เป็น `running` แล้ว ทำให้ fire โดยไม่จำเป็นทุกครั้งที่กด; แก้ให้ listeners ลบตัวเองออกเมื่อ unlock สำเร็จ
- **[PWA] `urlencode()` ควรเป็น `rawurlencode()`** — `urlencode` encode space เป็น `+` ซึ่งผิด RFC 3986 สำหรับ path segment; เปลี่ยนเป็น `rawurlencode()` ให้ได้ `%20` ตาม spec (ไม่มีผลในทางปฏิบัติเพราะ path ไม่มีช่องว่าง แต่ถูกต้อง)

---

## v1.5.2 (2026-12-17)

### 🐛 Bug Fixes
- **[PWA] Bookmark/Add to Home Screen เปิดมาผิดหน้า** — `start_url: 'waiter_display.php'` ใน manifest เป็น relative URL ที่บราวเซอร์บางตัว resolve ผิด ทำให้กด shortcut แล้วเด้งไป `/ServeDisplay/waiter_display.php` แทนที่จะเป็น `/ServeDisplay/S8/waiter_display.php`; แก้โดยส่ง `?from=SCRIPT_NAME` จาก `waiter_display.php` ให้ `manifest.php` แล้วใช้เป็น **absolute** `start_url` (เหมือน Checker); เพิ่ม `scope` ให้แต่ละสถานีติดตั้ง PWA แยกกันได้ถูกต้อง

---

## v1.5.1 (2026-12-15)

### 🐛 Bug Fixes
- **[Sound] AudioContext ไม่ถูก unlock บน Chrome/Safari** — `ctx.resume()` ต้องเรียกจาก user gesture เท่านั้น; ถ้าเสียงดังจาก timer อัตโนมัติ (ไม่มีการกด) context ยังคง suspended → ไม่มีเสียง; แก้โดยเพิ่ม `click`/`touchstart`/`keydown` listener ที่ call `ctx.resume()` เมื่อผู้ใช้กดครั้งแรก
- **[Sound] toggle เสียงใน Settings บันทึก localStorage ทันที ทำให้ Cancel ไม่คืนค่า** — listener ใน `initSound()` เรียก `localStorage.setItem` ทุกครั้งที่ toggle เปลี่ยน ทำให้กด Cancel แล้วค่ายังเปลี่ยน; แก้โดยลบ `localStorage.setItem` ออกจาก listener (`saveSettings()` จัดการให้แล้ว)

---

## v1.5.0 (2026-12-14)

### 🔔 ฟีเจอร์ใหม่
- **[Sound] เสียงแจ้งเตือนออเดอร์ใหม่** — โหลด `alert.wav` จาก server อัตโนมัติ; fallback ไป IndexedDB (ไฟล์ที่เคย upload ไว้); รองรับ upload ไฟล์เสียงเอง; preview ก่อนใช้งาน; toggle เปิด/ปิดมีผลทันที
- **[Multi-station] โฟลเดอร์สถานีตัวอย่าง S1 / S2** — แต่ละโฟลเดอร์มี 3 ไฟล์เท่านั้น: `waiter_display.php`, `api_waiter.php` (one-line include), และ `settings.local.php` (เฉพาะ computer_id + computer_name)

### 🐛 Bug Fixes
- **[Sound] `ctx.resume()` ไม่ await** — `playAlertSound` ยิง `start(0)` ก่อน AudioContext resume เสร็จ → ไม่มีเสียงบน Chrome/Safari; แก้เป็น `async/await`
- **[Sound] `decodeAudioData` error เงียบ** — ถ้า WAV โหลดไม่ได้ UI ค้างแสดง "กำลังโหลด..." ตลอด; แก้ให้ error callback เรียก `_sSoundNotFound()`
- **[Multi-station] Assets 404 บน S1/S2** — `icon-192.png`, `favicon.png`, `manifest.json`, `alert.wav` ใช้ relative path → 404 เมื่อเปิดจาก subfolder; แก้ด้วย `getAssetBase()` ใน `config.php` คำนวณ prefix `../` อัตโนมัติ

### ⚙️ Internal
- เพิ่ม `getAssetBase()` ใน `config.php`
- เพิ่ม `ASSET_BASE` JS constant สำหรับ path ไฟล์ assets ใน JS

---

## v1.4.2 (2026-12-14)

### ✨ ฟีเจอร์ใหม่
- **[Multi-station] รองรับโฟลเดอร์สถานีย่อย (S1/, S2/, ...)** — `loadLocalSettings()` merge parent `settings.local.php` (DB config) กับ station `settings.local.php` (Computer ID) อัตโนมัติ; `getSettingsLocalFilePath()` บันทึกลงโฟลเดอร์สถานีที่ถูกต้อง

### 🐛 Bug Fixes
- **[Config] `realpath()` fallback ผิด** — `dirname(realpath('') ?: __DIR__)` คืนค่า parent ของ `__DIR__` เมื่อ `SCRIPT_FILENAME` ว่าง ทำให้ settings อ่าน/เขียนผิดโฟลเดอร์; แก้โดยเช็ค `!== false` ก่อนเรียก `dirname()`

---

## v1.4.1 (2026-12-11)

### 🎨 UI
- **[Header] เปลี่ยน icon หัวโปรแกรม** — แทน emoji 🍽️ ด้วยรูป `icon-192.png` (PWA icon จริง)
- **[Empty state] ลบ emoji** — 🎉/📋/🍳 ใน placeholder "รอเสิร์ฟ / เสิร์ฟแล้ว / อยู่ในครัว" ถูกลบออก

### 🐛 Bug Fixes
- **[Pill] ⏳ หลงเหลือใน partial-serve badge** — ลบออกจาก pill แสดงสัดส่วน `served/total`
- **Dead code** — ลบ `saleModeIcon()` call ที่ไม่ได้ใช้ผลลัพธ์ และ CSS class `.mode-sep-icon` ที่ไม่มีผล

---

## v1.4.0 (2026-12-11)

### 🎨 UI
- **ลบ emoji ออกจากหน้าจอหลัก** — filter tab (รอเสิร์ฟ / เสิร์ฟแล้ว / อยู่ในครัว), pill badge บน card, meta row (เวลา / จำนวน / สถานะ), item rows (ชื่อเซต / comment / ชื่อผู้เสิร์ฟ / เวลา), ปุ่ม serve/unserve, toast message, elapsed time badge, queue badge; คง 📷 ไว้บนปุ่มกล้องและ icon ใน settings เพราะทำหน้าที่เป็น icon แทนคำ
- **kitchen tab status indicator** — แทน 🍳/⏳ ด้วย dot สีแดง/เทาขนาดเล็ก (8px) แสดงสถานะกำลังทำ/รอทำ

---

## v1.3.9 (2026-12-11)

### 🐛 Bug Fixes
- **[CSS] `.s-filter-chip` invisible** — `var(--accent)` ไม่มีการนิยามใน `:root`; แก้เป็น `var(--primary)` (สีน้ำเงิน); chip "ทั้งหมด" แก้ text color จาก `var(--bg)` → `#fff` เพื่อ contrast ที่ดีขึ้น; ผลกระทบ: chip โซน/SaleMode ในหน้าตั้งค่าแสดง invisible (text ขาวบน background ใส)
- **[Auto-hide] ไม่ทำงานถ้าเสิร์ฟครบขณะอยู่ tab อื่น** — เงื่อนไข `filter === 'wait'` ก่อน schedule timer ทำให้ `prevTableAllDone` ถูก set เป็น `true` โดยไม่ schedule → กลับมา wait tab ก็ไม่เห็น transition false→true; แก้โดยลบเงื่อนไข `filter === 'wait'` ออก (timer schedule ทุก tab, `pendingHide` ยังควบคุม visibility เฉพาะ wait tab)
- **[onclick injection] tapUnserveAll ชื่อโต๊ะที่มี quote** — `'${esc(cardTitle)}'` ใน onclick attribute: ถ้าชื่อโต๊ะมี single quote จะ break JS syntax; แก้ด้วย `data-name` attribute และ `this.dataset.name` แทนการ inline ชื่อ

---

## v1.3.8 (2026-12-11)

### ✨ ฟีเจอร์ใหม่
- **Auto-hide card หลังเสิร์ฟครบ** — เพิ่ม select "ซ่อน card หลังเสิร์ฟครบ" ในหน้าตั้งค่า (ปิด / 5 / 10 / 30 / 60 วินาที, default = ปิด); เมื่อเสิร์ฟครบทุกรายการ card จะแสดง (c-done) ต่ออีก X วินาทีแล้วหายออกจาก tab รอเสิร์ฟ ยังเห็นได้ใน tab เสิร์ฟแล้ว; ถ้า un-serve ก่อนหมดเวลาจะยกเลิก timer ทันที; บันทึกลง localStorage

---

## v1.3.7 (2026-12-11)

### ✨ ฟีเจอร์ใหม่
- **เรียงลำดับ card** — เพิ่มตัวเลือก 3 แบบในหน้าตั้งค่า: ⏱ เวลา (รอนานสุดก่อน, default), 🔢 โต๊ะ (เรียงชื่อโต๊ะ natural sort), 📍 โซน (เรียงตาม ZoneID แล้วตามชื่อโต๊ะ); บันทึกลง localStorage
- **API: ส่ง ZoneID ต่อ row** — LEFT JOIN tableno ทุก request เพื่อให้ sort by zone ทำงานได้ (ถ้า DB ไม่มีตาราง tableno จะ fallback เป็น 0)

---

## v1.3.6 (2026-12-11)

### ✨ ฟีเจอร์ใหม่
- **ปรับขนาดตัวอักษร S/M/L** — เพิ่มปุ่ม S/M/L ในหน้าตั้งค่า section การแสดงผล; L เหมาะสำหรับจอ TV/tablet ที่มองจากระยะไกล; บันทึกลง localStorage, เห็นผลทันทีโดยไม่ต้อง reload

---

## v1.3.5 (2026-12-11)

### ✨ ฟีเจอร์ใหม่
- **Elapsed time + สีเตือน** — แสดงเวลาที่รอเสิร์ฟบน card header (⏱ X นาที) พร้อมเปลี่ยนสีขอบ card อัตโนมัติ: 🟡 เหลือง = ถึง threshold แรก, 🔴 แดง = ถึง threshold ที่สอง; ค่า default 10/20 นาที (จาก config.php)
- **ตั้งค่า threshold ในหน้าตั้งค่า** — เพิ่ม row "⏱ แจ้งเตือนเวลารอ" ใน section การแสดงผล พร้อม 2 input (🟡/🔴); เปลี่ยนค่าแล้วเห็นผลทันทีบนหน้าจอ; บันทึกลง localStorage

---

## v1.3.4 (2026-12-11)

### ✨ ฟีเจอร์ใหม่
- **แสดง Zone / SaleMode filter ในหน้าตั้งค่า** — section "กรองสถานี" แสดง chip อ่านอย่างเดียวว่าสถานีนี้กรองโซนและ SaleMode อะไรไว้บ้าง; ถ้าไม่มีการกรองแสดง "ทั้งหมด"; ตั้งค่าที่ POS → Manage Computer Checker

### 🐛 Bug Fixes
- **[api] SaleModeID column ไม่มีใน DB บางระบบ** — เพิ่ม `columnExists()` ตรวจก่อนใช้ column ใน SELECT / WHERE; ถ้าไม่มีคอลัมน์จะข้าม filter และ fallback เป็น `0 AS SaleModeID`
- **[api] cookSql ใช้ alias `o.` ผิด** — แก้เป็น `c.SaleModeID` ให้ตรงกับ alias ของ cookSql

---

## v1.3.3 (2026-12-11)

### ✨ ฟีเจอร์ใหม่
- **ระบบภาษา ไทย / English** — กดปุ่ม `EN`/`TH` ที่ header หรือในหน้าตั้งค่า เพื่อสลับภาษาข้อความทั้งหมด (ทั้ง UI หลัก ปุ่มกรอง card รายการ modal ยืนยัน toast และหน้าตั้งค่า); ภาษาที่เลือกบันทึกลง localStorage
- **ปรับจำนวนคอลัมน์** — เพิ่มตัวเลือก Auto / 1–6 คอลัมน์ในหน้าตั้งค่า (`การแสดงผล › จำนวนคอลัมน์`); Auto = responsive ตามขนาดหน้าจอ (พฤติกรรมเดิม); กำหนดเองบันทึกลง localStorage และมีผลทันที

### 🔍 ตรวจสอบ
- ตรวจ code audit ครั้งที่ 1 (2026-12-11) — ไม่พบ bug ร้ายแรง
- พบข้อสังเกตเล็กน้อย 2 จุด: (1) ชื่อโต๊ะที่มี HTML entity (`&`, `<`) อาจแสดงเป็น entity literal ใน modal/toast — ความเสี่ยงต่ำมากเพราะชื่อโต๊ะร้านอาหารไม่มีอักขระเหล่านี้ในทางปฏิบัติ; (2) label ปุ่มกล้องไม่อัปเดตทันทีขณะกล้องเปิดอยู่ — แก้ตัวเองเมื่อกด Stop ตามปกติ

---

## v1.3.2 (2026-12-09)

### 🐛 Bug Fixes
- **[Barcode] Camera cooldown 1500→3000ms** — ถ้า API ใช้เวลา >1500ms กล้องจะสแกนซ้ำทำให้เสิร์ฟซ้ำ 2 ครั้ง; แก้เป็น 3000ms ตาม checker v1.12.2
- **[Barcode] Keyboard cooldown 1500→3000ms** — ปัญหาเดียวกับกล้อง แต่เกิดจาก barcode gun อ่านเร็ว
- **[Barcode] Keyboard รับแค่ตัวเลข** — QR code แบบ alphanumeric จาก keyboard gun ไม่ผ่าน; แก้ regex เป็น `[A-Za-z0-9\-_]`
- **[Barcode] Enter key double-action** — เพิ่ม `e.preventDefault()` ตอนกด Enter ป้องกัน event ลามไปกดปุ่มที่ focus อยู่ด้วย

---

## v1.3.1 (2026-12-09)

### ฟีเจอร์ใหม่

| ฟีเจอร์ | รายละเอียด |
|---|---|
| **Zone filter (By Zone)** | กรองโต๊ะตาม Table Zone — อ่านจาก DB table `checkeraccesstablezone` ก่อน fallback ไป `allowed_zone_ids` ใน settings.local.php; ไม่มี row ใน DB = แสดงทุกโซน (ตาม POS intent); `ComputerID = 0` = ใช้ local ทั้งหมด |
| **SaleMode filter** | กรองตาม SaleMode — อ่านจาก DB table `checkeraccesssalemode` ก่อน fallback ไป `allowed_sale_mode_ids` ใน settings.local.php; ใช้ logic เดียวกับ Zone filter |

### หมายเหตุ
- ตั้งค่าผ่านหน้า "Manage Computer Checker" ใน POS ฝั่ง POS เป็นผู้ write, Serve Display อ่านอย่างเดียว
- `allowed_sale_mode_ids` / `allowed_zone_ids` ใน settings.local.php เป็น legacy — ถูก ignore อัตโนมัติเมื่อ DB table มีอยู่

---

## v1.2.0 (2026-05-17)

### ฟีเจอร์ใหม่

| ฟีเจอร์ | รายละเอียด |
|---|---|
| Settings modal (กด logo 3 ครั้ง) | กดโลโก้ซ้ายบน 3 ครั้งติดกัน → เปิดหน้าตั้งค่าโปรแกรม |
| ตั้งค่า DB Connection | แก้ Host / Port / DB name / User / Password ผ่าน UI โดยไม่ต้อง SSH แก้ไฟล์ |
| ตั้งค่า Computer ID / ชื่อสถานี | กำหนด station สำหรับ nonKds filter ผ่าน UI ได้เลย |
| ตั้งค่า Refresh interval | เลือก 10 / 15 / 30 / 60 วินาที บันทึก localStorage มีผลทันทีในรอบถัดไป |
| toggle เสียงแจ้งเตือน | เปิด/ปิด sound alert บันทึก localStorage |
| nonKds auto-serve | รายการที่ PrinterID ไม่ใช่ของ station นี้ → virtual ServeStatus=1 ทันที — ไม่ write DB |
| Auto-serve set header (nonKds) | sub-item ทุกตัวในกลุ่มเป็น nonKds → header auto-tick ตามโดยอัตโนมัติ |
| ซ่อนหัวเซ็ตโล่ง | หัวเซ็ตที่ sub-items ยังอยู่ในครัวหรือไม่มีเลย → ซ่อนใน tab รอเสิร์ฟ |

---

### API ใหม่

| action | method | ทำอะไร |
|---|---|---|
| `get_settings` | GET | อ่านค่าจาก settings.local.php + version (ทำงานได้ก่อน DB connect) |
| `save_settings` | POST | เขียน settings.local.php — password ว่าง = คงค่าเดิม |

---

### บัคที่แก้ไขใน v1.2.0

| # | บัค | การแก้ |
|---|---|---|
| 23 | applyNonKds Pass 2 mark `_nonKds=true` บน set header ของ station ตัวเอง → กดไม่ได้ | Pass 2 set แค่ `ServeStatus=1` ไม่ set `_nonKds` |
| 24 | tapUnserveAll optimistic reset ล้าง ServeStatus ของ nonKds rows | เพิ่ม `if (!r._nonKds)` ก่อน reset |
| 25 | cascade tap header รวม nonKds sub-items ใน targets → เรียก API ผิด | เพิ่ม `&& !s._nonKds` ใน filter |
| 26 | renderChips done tab ใช้ `every` ทั้งที่ done tab ใช้ `some` → chip ไม่ตรง | เปลี่ยน `every` เป็น `some` |

---

## v1.1.0 (2026-05-14)

### ฟีเจอร์ใหม่

| ฟีเจอร์ | รายละเอียด |
|---|---|
| ซ่อนรายการที่เสิร์ฟแล้วในแท็บ รอเสิร์ฟ | รายการที่ติ๊กแล้วจะหายไปจากแท็บ รอเสิร์ฟ ทันที |
| แท็บ เสิร์ฟแล้ว แสดงทุกโต๊ะที่มีรายการเสิร์ฟ | ไม่ต้องรอให้ครบทุกรายการในโต๊ะก่อน — มีบางรายการเสิร์ฟแล้วก็ขึ้น |
| Cascade click บน set header | คลิกที่ set header → ติ๊ก/ยกเลิกติ๊ก sub-item ทุกรายการในกลุ่มพร้อมกัน |
| Auto-serve header | เมื่อ sub-item ทุกตัวในกลุ่มถูกติ๊กครบ → ตัวหัวเซ็ตจะโดนติ๊กตามอัตโนมัติ |
| แสดงหมายเลขคิว (QueueName) | badge 🎫 ชื่อคิวในหัวการ์ดแต่ละโต๊ะ — ตรงกับจอ Checker |
| แสดง ProcessID บน set-divider | `#000042` ใต้ชื่อเซ็ต ใช้อ้างอิงกับจอ KDS ในครัว |

---

### บัคที่แก้ไขใน v1.1.0

| # | บัค | การแก้ |
|---|---|---|
| 16 | sub-item (ProductSetType < 0) ไม่แสดงในจอเสิร์ฟ (1) | COALESCE(FinishDateTime, SubmitOrderDateTime) ใน WHERE filter ครอบ sub-item ที่ไม่มี FinishDateTime |
| 17 | sub-item ไม่แสดงในจอเสิร์ฟ (2) | `placed` Set ใน sortItemsBySet ใช้ ProductLevelID ที่ซ้ำกัน (price tier) แก้เป็น ProcessID |
| 18 | การจัดกลุ่ม sub-item ในแท็บ อยู่ในครัว พัง | cookSql ขาด ProcessID column — เพิ่มเข้าไปใน SELECT |
| 19 | จำนวนรายการในครัว (cooking badge) นับ sub-item ซ้ำ | กรองเฉพาะ ProductSetType >= 0 ก่อนนับ |
| 20 | backdrop modal ทำงานได้แค่ครั้งเดียว | เปลี่ยนจาก `{once:true}` เป็น named function + removeEventListener ใน close() |
| 21 | unserve_item / unserve_table ไม่ตรวจสอบ StaffID | เพิ่ม if ($staff <= 0) return 400 ทั้งสอง action |
| 22 | FinishDateTime ของ sub-item เป็น NULL ทำให้เวลาแสดงผิด | สืบทอด FinishDateTime จาก set header ลงมาใน sortItemsBySet |

---

## v1.0.0-beta (2026-05-12)

หน้าจอสำหรับพนักงานเสิร์ฟ ใช้คู่กับระบบ KDS ในครัว  
สถานะ: **Pilot / ทดลองใช้งาน**

---

### ฟีเจอร์หลัก

| ฟีเจอร์ | รายละเอียด |
|---|---|
| Login พนักงาน | กรอกรหัสพนักงาน บันทึก session ใน localStorage |
| ติ๊กเสิร์ฟทีละรายการ | กดที่ item row — optimistic update พร้อม rollback ถ้า API ล้มเหลว |
| เสิร์ฟครบโต๊ะ | ปุ่ม "เสิร์ฟครบโต๊ะ" ด้านล่างการ์ด |
| ยกเลิกเสิร์ฟ | ยกเลิกทีละรายการหรือทั้งโต๊ะ พร้อม custom confirm modal |
| 3 tabs | รอเสิร์ฟ / เสิร์ฟแล้ว / อยู่ในครัว (read-only) |
| สถานะครัว | badge 🍳 แสดงจำนวนรายการที่ยังทำอยู่ต่อโต๊ะ |
| ค้นหาโต๊ะ | search box กรองแบบ real-time + chip โต๊ะกด jump ได้ |
| เวลา checkout | แสดง HH:MM ของแต่ละรายการ (FinishDateTime) |
| ชื่อผู้เสิร์ฟ | แสดง badge สีเขียวข้างรายการที่เสิร์ฟแล้ว |
| กลุ่มเซต | หัวเซ็ต (ProductSetType=7) เป็น divider คั่นแต่ละรอบสั่ง |
| Responsive grid | 1→2→3→4 คอลัมน์ตามขนาดหน้าจอ |
| PWA | ติดตั้งเป็น shortcut บนมือถือ/แท็บเล็ตได้ |
| Fullscreen | ปุ่มเต็มจอในหัว |
| Sticky bar | filter tab + search ติดด้านบนเสมอตอน scroll |

---

### ไฟล์ในโปรเจ็ค

| ไฟล์ | บทบาท |
|---|---|
| `waiter_display.php` | หน้าจอหลัก (UI + JavaScript) |
| `api_waiter.php` | Backend API — list_pending, serve_item, unserve_item, serve_table, unserve_table, lookup_staff |
| `config.php` | ค่า config ทั่วไป, DB connection, helper functions |
| `auth_check.php` | ตรวจสอบ authentication |
| `settings.local.php` | ค่า DB และ local settings (ไม่ commit เข้า git) |
| `manifest.json` | PWA manifest |
| `manual.php` | คู่มือการใช้งานและการตั้งค่า (ภาษาไทย) |
| `.gitignore` | ป้องกัน settings.local.php ถูก overwrite โดย git pull |

---

### โครงสร้าง DB

ตาราง `orderprocessdetailfront` — คอลัมน์ที่เพิ่มเข้ามา:

```sql
ALTER TABLE orderprocessdetailfront
  ADD COLUMN ServingStaffID  INT      NOT NULL DEFAULT 0,
  ADD COLUMN ServingDateTime DATETIME NULL     DEFAULT NULL;
```

| คอลัมน์ | ความหมาย |
|---|---|
| `ServingStaffID` | StaffID ของพนักงานที่เสิร์ฟ (0 = ยังไม่เสิร์ฟ) |
| `ServingDateTime` | เวลาที่เสิร์ฟ (NULL = ยังไม่เสิร์ฟ) |

ServeStatus กำหนดจาก `ServingDateTime IS NOT NULL`

---

### API Endpoints

`api_waiter.php?action=<action>`

| action | method | ทำอะไร |
|---|---|---|
| `list_pending` | GET | ดึงรายการ ProcessStatus=1 ใน 24 ชั่วโมงย้อนหลัง พร้อม cooking_rows |
| `serve_item` | POST | ติ๊กเสิร์ฟ 1 รายการ (ต้องมี StaffID > 0) |
| `unserve_item` | POST | ยกเลิกเสิร์ฟ 1 รายการ |
| `serve_table` | POST | เสิร์ฟทุกรายการในโต๊ะที่ยังไม่เสิร์ฟ |
| `unserve_table` | POST | ยกเลิกเสิร์ฟทุกรายการในโต๊ะ |
| `lookup_staff` | POST | ค้นหาพนักงานจาก StaffCode |

---

### บัคที่แก้ไปทั้งหมด

| # | บัค | การแก้ |
|---|---|---|
| 1 | คลิกรายการเดียวไปทั้งโต๊ะ | แก้ tapItem ให้อัปเดตเฉพาะแถวที่คลิก + API WHERE ครบ 6 field |
| 2 | rowKey ไม่มี TableID ทำให้ key ชน | เพิ่ม `_${TableID}` ใน rowKey |
| 3 | รายการที่ติ๊กแล้วบางส่วนกดยกเลิกไม่ได้ | ลบ logic lock served items ออก ทุก row กดได้ |
| 4 | unserve_table ไม่มี date filter | เพิ่ม FinishDateTime filter + ServingDateTime IS NOT NULL |
| 5 | StaffID=0 บันทึก DB ได้ | เช็ค STAFF_ID ใน JS ก่อนทุก action + validate server-side |
| 6 | หน้าว่างเปล่า (rows=0) | CURDATE() filter ไม่ครอบ FinishDateTime เมื่อวาน เปลี่ยนเป็น NOW()-24H |
| 7 | cooking query ไม่มี date filter | เพิ่ม SubmitOrderDateTime >= NOW()-24H |
| 8 | unserve_item ไม่มี date filter | เพิ่ม FinishDateTime >= NOW()-24H |
| 9 | serve_item ไม่ป้องกัน double-serve | เพิ่ม AND ServingDateTime IS NULL |
| 10 | debug_query เปิดให้ทุกคนเรียกได้ | ลบออก |
| 11 | StaffID ไม่ validate ฝั่ง server | เพิ่ม if ($staff <= 0) return 400 |
| 12 | confirmUnserve แสดง modal ก่อน login check | เพิ่ม STAFF_ID check ก่อนเปิด modal |
| 13 | loading spinner ไม่ span เต็ม grid | เพิ่ม grid-column:1/-1 |
| 14 | browser confirm() โชว์ domain name | เปลี่ยนเป็น custom modal |
| 15 | หัวเซ็ตกองรวมกัน ลูกแยก | จัดกลุ่มด้วย ParentProcessID + render เป็น divider |

---

### ข้อจำกัดที่รู้อยู่ (Known Limitations)

- รีเฟรชทุก **30 วินาที** — ไม่ใช่ real-time WebSocket
- ยังไม่มีเสียงแจ้งเตือนเมื่อมีออเดอร์ใหม่
- ชื่อ file ยังเป็น `waiter_display.php`

---

### การตั้งค่า (settings.local.php)

```php
<?php
return array(
  'db_host'              => '127.0.0.1',
  'db_port'              => 3306,
  'db_name'              => 'your_db',
  'db_user'              => 'your_user',
  'db_pass'              => 'your_pass',
  'current_computer_id'  => 1,
  'current_computer_name'=> '',
  'finish_staff_id'      => 1,
  'threshold_yellow'     => 10,
  'threshold_red'        => 20,
  'sound_enabled'        => 0,
  'barcode_camera_enabled'=> 1,
  'kds_two_step_checkout' => 0,
);
```

> ไฟล์นี้ไม่ถูก commit เข้า git (อยู่ใน .gitignore) ต้องสร้างบน server เอง
