<?php
/**
 * Education Consultancy — Ultra-Fast Zero-Bar Two-Way EN <-> 日本語 Translator
 * with Upgraded Visual Click-to-Edit Mode (Text in EN/JP, Images, CSS Backgrounds)
 * for Logged-In Editors.
 *
 * Architecture:
 * 1. Two-way Auto-Translation (EN -> JP and JP -> EN) via parallel PHP `curl_multi`
 *    with permanent DB caching (`kh_edu_ja_cache_v1` and `kh_edu_en_cache_v1`).
 * 2. Visual Click-to-Edit Mode for logged-in `edit_pages` users in BOTH `EN` and `日本語`:
 *    - Edit any text in `EN` or `日本語` directly on the live page.
 *    - Click any content `<img>` to swap/save via WordPress Media Library (`wp.media()`).
 *    - Click floating "Change Background" pills on CSS `background-image` sections to swap/save.
 *    - Image & background overrides apply globally across both `EN` and `日本語`.
 * 3. Clean 3-mode switch + override inspection/reset in WP Admin -> Site Translator.
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============================================================================
 * 1. SETTINGS DEFAULTS, GETTER, SANITIZER & MEDIA OVERRIDES
 * ============================================================================ */

function kh_get_maingate_curated_phrases() {
	$cur_year = gmdate( 'Y' );
	return array(
		// Navbar & Brand
		array( 'en' => 'Khakehashi Group', 'ja' => 'カケハシグループ' ),
		array( 'en' => 'Nepal × Japan Bridge', 'ja' => 'ネパール × 日本の架け橋' ),
		// Home Hero & Eyebrow
		array( 'en' => 'Kathmandu', 'ja' => 'カトマンズ' ),
		array( 'en' => 'Tokyo', 'ja' => '東京' ),
		array( 'en' => 'Kathmandu 27°N', 'ja' => 'カトマンズ 北緯27°' ),
		array( 'en' => 'Tokyo 35°N', 'ja' => '東京 北緯35°' ),
		array( 'en' => 'Nepal × Japan Corporate Hub', 'ja' => 'ネパール × 日本 総合拠点' ),
		array( 'en' => 'Your Trusted Gateway Between Nepal & Japan', 'ja' => 'ネパールと日本を結ぶ信頼のゲートウェイ' ),
		array(
			'en' => 'Choose your dedicated portal below — connecting students, schools, and skilled professionals with verified Japanese opportunities.',
			'ja' => '学生・学校・専門人材を日本の確かな機会へつなぐ専用ポータルを以下からお選びください。',
		),
		array( 'en' => 'Select Your Specialized Portal', 'ja' => '専門ポータルを選択' ),
		array(
			'en' => 'Navigate directly to our dedicated Japan Education Consultancy, Educational Tours, or SSW Talent Preparation platforms below.',
			'ja' => '日本留学コンサルティング、教育ツアー、SSW（特定技能）人材育成の各専門プラットフォームへ直接アクセスできます。',
		),
		// Home Card 1: Education
		array( 'en' => 'Language & Visa Consultancy', 'ja' => '日本語教育・ビザ支援' ),
		array( 'en' => 'Khakehashi Education', 'ja' => 'カケハシ教育' ),
		array( 'en' => 'Study in Japan from Nepal', 'ja' => 'ネパールから日本への留学' ),
		array(
			'en' => 'Structured Japanese language classes (JLPT N5 & N4), partner language schools & universities in Japan, COE documentation, and end-to-end student visa guidance.',
			'ja' => '体系的な日本語講座（JLPT N5・N4）、日本の提携日本語学校・大学への進学、在留資格認定証明書（COE）書類作成から留学ビザ申請まで一貫してサポートします。',
		),
		array( 'en' => 'JLPT N5/N4 · Top Japan Univs · COE Visa', 'ja' => 'JLPT N5/N4 · 日本の名門大学 · COEビザ' ),
		array( 'en' => 'JLPT N5 & N4', 'ja' => 'JLPT N5・N4' ),
		array( 'en' => 'COE & Visas', 'ja' => 'COE・ビザ支援' ),
		array( 'en' => 'Japan Schools', 'ja' => '日本の提携校' ),
		array( 'en' => 'Access Education Portal', 'ja' => '教育ポータルへ' ),
		// Home Card 2: Educational Tours
		array( 'en' => 'Khakehashi Educational Tours', 'ja' => 'カケハシ教育ツアー' ),
		array( 'en' => 'Structured Japan Tours for Schools & Colleges', 'ja' => '学校・大学向け日本教育ツアー' ),
		array(
			'en' => 'Curriculum-aligned educational tours to Japan for Grades 8–12 schools and colleges — with vetted accommodation, Japan-based coordinators, and 24/7 student safety support.',
			'ja' => '中高生（8〜12年生）および大学生向けに、厳選された宿泊施設、日本現地コーディネーター、24時間体制の安全サポートを備えたカリキュラム連動型の日本教育ツアーを提供します。',
		),
		array( 'en' => 'Grades 8–12 · 24/7 Japan Coordinators', 'ja' => '8〜12年生対象 · 24時間日本現地スタッフ' ),
		array( 'en' => 'Grades 8–12', 'ja' => '8〜12年生対象' ),
		array( 'en' => 'Japan Coordinators', 'ja' => '日本現地スタッフ' ),
		array( 'en' => '24/7 Safety', 'ja' => '24時間安全体制' ),
		array( 'en' => 'Access Tours Portal', 'ja' => 'ツアーポータルへ' ),
		// Home Card 3: SSW
		array( 'en' => 'Nepal × Japan · SSW', 'ja' => 'ネパール × 日本 · SSW' ),
		array( 'en' => 'Khakehashi SSW', 'ja' => 'カケハシSSW' ),
		array( 'en' => 'Preparing people. Bridging futures.', 'ja' => '人材を育て、未来をつなぐ。' ),
		array(
			'en' => 'We prepare aspiring Nepali professionals for Japan through Japanese language education, sector-specific skills-test preparation and workplace orientation — in partnership with Sylvia Manpower.',
			'ja' => 'Sylvia Manpowerとの提携のもと、日本語教育・分野別技能試験対策・職場オリエンテーションを通じて、日本で活躍を目指すネパール人人材の育成を行っています。',
		),
		array( 'en' => 'Language · Skills Test · Sylvia Manpower', 'ja' => '日本語教育 · 技能試験 · Sylvia Manpower' ),
		array( 'en' => 'Skills Prep', 'ja' => '技能試験対策' ),
		array( 'en' => 'Orientation', 'ja' => '職場研修' ),
		array( 'en' => 'Sylvia Manpower', 'ja' => 'Sylvia Manpower' ),
		array( 'en' => 'Access SSW Portal', 'ja' => 'SSWポータルへ' ),
		// Home Trust Strip
		array( 'en' => 'Dedicated teams across Kathmandu and Japan.', 'ja' => 'カトマンズと日本に専任チームを配置。' ),
		array( 'en' => '3 Specialized Divisions', 'ja' => '3つの専門事業部門' ),
		array( 'en' => 'Education, School Tours, and SSW Preparation.', 'ja' => '日本留学・教育ツアー・SSW人材育成。' ),
		array( 'en' => 'Transparent & People-First', 'ja' => '透明性と人中心の支援' ),
		array( 'en' => 'Structured guidance from Bagbazar HQ to Japan.', 'ja' => 'バグバザール本社から日本まで一貫した丁寧な案内。' ),
		// About Page
		array( 'en' => 'About Khakehashi Group', 'ja' => 'カケハシグループについて' ),
		array( 'en' => 'A Bridge Built on Trust Between Nepal & Japan', 'ja' => 'ネパールと日本を信頼で結ぶ架け橋' ),
		array( 'en' => '“Khakehashi” means', 'ja' => '「かけはし」は日本語で' ),
		array( 'en' => 'connecting bridge', 'ja' => 'つなぐ架け橋' ),
		array(
			'en' => 'in Japanese. Born from lived experience across both countries, Khakehashi Group unites three specialized divisions serving students, schools, and aspiring professionals.',
			'ja' => 'を意味します。両国での実体験から生まれたカケハシグループは、学生・学校・専門人材を支える3つの専門部門を統合しています。',
		),
		array(
			'en' => 'in Japanese. Founded by a dedicated team with deep personal and professional ties to both Nepal and Japan, Khakehashi Group unites three specialized divisions serving students, schools, and aspiring professionals.',
			'ja' => 'を意味します。ネパールと日本の双方に深い縁を持つ専任チームによって設立されたカケハシグループは、学生・学校・専門人材を支える3つの専門部門を統合しています。',
		),
		// About: Origin Story & Metrics
		array( 'en' => 'Our Origin Story', 'ja' => '私たちの原点' ),
		array( 'en' => 'Why Khakehashi Exists', 'ja' => 'カケハシが存在する理由' ),
		array(
			'en' => '“Khakehashi” means connecting bridge in Japanese — built as a living bridge of trust, transparency, and shared purpose between Nepal and Japan.',
			'ja' => '「かけはし」は日本語で「架け橋」を意味し、ネパールと日本を結ぶ信頼・透明性・共通の志の生きた架け橋として設立されました。',
		),
		array(
			'en' => 'Born from four passionate founders who experienced both the quiet strength of Japanese craftsmanship and the warmth of Nepali community life, Khakehashi Group began with a clear conviction: every student, school group, and working professional deserves honest guidance, structured preparation, and reliable on-ground care across borders.',
			'ja' => '日本のものづくりの静かな力強さとネパールの温かいコミュニティの双方を経験した4人の情熱ある創設者から生まれたカケハシグループは、「すべての学生・学校団体・専門人材は、国境を越えて誠実な案内、体系的な準備、そして確かな現地サポートを受ける権利がある」という信念から始まりました。',
		),
		array( 'en' => 'Nepal 27°N / 85°E', 'ja' => 'ネパール 北緯27° / 東経85°' ),
		array( 'en' => 'Japan 35°N / 139°E', 'ja' => '日本 北緯35° / 東経139°' ),
		array( 'en' => 'Kathmandu HQ ↔ Japan Hubs', 'ja' => 'カトマンズ本社 ↔ 日本拠点' ),
		array( 'en' => 'Bagbazar, Tokyo, Kyoto & Osaka', 'ja' => 'バグバザール・東京・京都・大阪' ),
		array( 'en' => 'Living Bridge', 'ja' => '生きた架け橋' ),
		array( 'en' => 'Specialized Divisions', 'ja' => '専門事業部門' ),
		array( 'en' => 'Education, Educational Tours & SSW', 'ja' => '留学・教育ツアー・SSW' ),
		array( 'en' => 'Student & Travel Journeys', 'ja' => '留学・教育渡航実績' ),
		array( 'en' => 'Guided across Nepal & Japan', 'ja' => 'ネパール・日本間での支援実績' ),
		array( 'en' => 'COE Success Rate', 'ja' => 'COE交付率' ),
		array( 'en' => 'Disciplined documentation & filing', 'ja' => '厳格な書類審査と申請管理' ),
		array( 'en' => 'Kathmandu & Japan On-Ground Teams', 'ja' => 'カトマンズ・日本現地チーム' ),
		array( 'en' => 'Bilingual coordinators in both countries', 'ja' => '両国にバイリンガルスタッフ常駐' ),
		// About: 3 Division Pillars
		array( 'en' => 'Education Division', 'ja' => '教育事業部' ),
		array( 'en' => 'Education Consultancy', 'ja' => '留学コンサルティング' ),
		array(
			'en' => 'JLPT N5 & N4 physical and online classes in Kathmandu, direct partnerships with top Japan universities and language schools (Waseda, Sophia, Tsukuba, KUAS, ICU, APU, TIU, GLOBIS, Asuka, Mizobe & more), and end-to-end COE & visa guidance.',
			'ja' => 'カトマンズでのJLPT N5・N4対面／オンライン講座、日本の名門大学・日本語学校（早稲田、上智、筑波、京都先端科学、ICU、APU、TIU、GLOBIS、飛鳥、溝部など）との直接提携、そしてCOE・ビザ申請まで一貫して支援します。',
		),
		array( 'en' => 'JLPT N5 & N4 physical & online classes', 'ja' => 'JLPT N5・N4 対面・オンライン講座' ),
		array( 'en' => 'Waseda, Sophia, Tsukuba, KUAS & partner schools', 'ja' => '早稲田・上智・筑波・KUAS等 提携校多数' ),
		array( 'en' => 'End-to-end COE & student visa guidance', 'ja' => 'COE取得から学生ビザまで一貫支援' ),
		array(
			'en' => 'Structured JLPT N5 & N4 classes in Kathmandu, direct partnerships with Japanese language schools and universities, and transparent COE & visa guidance.',
			'ja' => 'カトマンズでの体系的なJLPT N5・N4講座、日本の日本語学校・大学との直接提携、透明性の高いCOE・ビザ申請支援を提供しています。',
		),
		array( 'en' => 'Visit Education Portal', 'ja' => '教育ポータルを見る' ),
		array( 'en' => 'Tours Division', 'ja' => 'ツアー事業部' ),
		array( 'en' => 'Schools & Colleges (Grades 8–12)', 'ja' => '中学・高校・大学（8〜12年生）' ),
		array(
			'en' => 'Safe, curriculum-aligned Japan journeys for Grades 8–12 schools and colleges beyond the classroom — combining vetted logistics, 24/7 Japan-based coordinators, and transparent parent communication.',
			'ja' => '教室の外での学びを広げる、中学・高校・大学（8〜12年生）向けの安全なカリキュラム連動型日本研修。厳選された行程管理、24時間日本現地コーディネーター、保護者への透明な連絡体制を備えています。',
		),
		array( 'en' => 'Curriculum-aligned Grades 8–12 journeys', 'ja' => '8〜12年生向けカリキュラム連動研修' ),
		array( 'en' => 'Vetted logistics & 24/7 Japan coordinators', 'ja' => '厳選手配と24時間日本現地サポート' ),
		array( 'en' => 'Transparent parent & school updates', 'ja' => '保護者・学校への透明な随時連絡' ),
		array(
			'en' => 'Safe, curriculum-aligned Japan educational journeys designed for Nepali schools and colleges (Grades 8–12) with 24/7 Japan-based coordinators.',
			'ja' => 'ネパールの学校・大学（8〜12年生）向けに設計された、日本現地コーディネーター24時間体制の安全なカリキュラム連動型教育ツアーです。',
		),
		array( 'en' => 'Visit Tours Portal', 'ja' => 'ツアーポータルを見る' ),
		array( 'en' => 'SSW Division', 'ja' => 'SSW事業部' ),
		array( 'en' => 'Khakehashi SSW Partnerships', 'ja' => 'カケハシSSWパートナーシップ' ),
		array( 'en' => 'SSW Partnerships', 'ja' => 'SSWパートナーシップ' ),
		array( 'en' => 'Preparing People. Bridging Futures.', 'ja' => '人材を育て、未来をつなぐ。' ),
		array(
			'en' => 'Japanese language education, sector-specific skills-test preparation, and workplace orientation in partnership with Sylvia Manpower — anchored in transparent preparation and responsible coordination.',
			'ja' => 'Sylvia Manpowerとの提携のもと、透明性の高い事前準備と責任ある調整を軸に、日本語教育・分野別技能試験対策・職場オリエンテーションを実施しています。',
		),
		array( 'en' => 'Japanese language & skills-test readiness', 'ja' => '日本語教育・分野別技能試験対策' ),
		array( 'en' => 'Workplace culture & career orientation', 'ja' => '職場文化・キャリアオリエンテーション' ),
		array( 'en' => 'In partnership with Sylvia Manpower', 'ja' => 'Sylvia Manpowerとの公式提携' ),
		array(
			'en' => 'Preparing aspiring Nepali professionals for Japan through language education, sector-specific skills-test readiness, and workplace orientation in partnership with Sylvia Manpower.',
			'ja' => 'Sylvia Manpowerとの提携により、日本語教育・分野別技能試験対策・職場オリエンテーションを通じて日本での就労を目指す人材を育成しています。',
		),
		array( 'en' => 'Visit SSW Portal', 'ja' => 'SSWポータルを見る' ),
		// About: The Khakehashi Way (Mission, Vision & Philosophy)
		array( 'en' => 'Mission, Vision & Philosophy', 'ja' => 'ミッション・ビジョン・理念' ),
		array( 'en' => 'The Khakehashi Way', 'ja' => 'カケハシの流儀（The Khakehashi Way）' ),
		array(
			'en' => 'Shared principles uniting Education, Educational Tours, and SSW Partnerships across Kathmandu and Japan.',
			'ja' => 'カトマンズと日本における教育・教育ツアー・SSWパートナーシップを結ぶ共通理念。',
		),
		array( 'en' => 'People first. Preparation always.', 'ja' => '人を中心に。準備を徹底して。' ),
		array(
			'en' => 'Every candidate and student begins with disciplined language mastery, workplace readiness, and honest expectations.',
			'ja' => 'すべての学生・候補者は、着実な語学習得、職場適応準備、そして誠実な見通しのもとで一歩を踏み出します。',
		),
		array( 'en' => 'Beyond the classroom', 'ja' => '教室を越えた学び' ),
		array(
			'en' => 'Structured educational journeys immerse Nepali students in Japanese classrooms, STEM hubs, and living culture safely.',
			'ja' => '体系的な教育研修を通じて、ネパールの学生が日本の教室・STEM拠点・生きた文化を安全に体験します。',
		),
		array( 'en' => 'Transparent, end-to-end guidance', 'ja' => '透明性の高い一貫サポート' ),
		array(
			'en' => 'From Bagbazar counseling to Japanese school tie-ups and COE filing, families receive clear milestones with zero guesswork.',
			'ja' => 'バグバザールでの相談から日本の提携校選定・COE申請まで、曖昧さのない明確な節目をご家族へ共有します。',
		),
		array( 'en' => 'Our Mission', 'ja' => 'ミッション' ),
		array( 'en' => 'Accessible, Ethical Japan Pathways', 'ja' => '開かれた誠実な日本への進路' ),
		array(
			'en' => 'Equip Nepali youth, schools, and professionals with verified language instruction, cultural fluency, and dependable placement support.',
			'ja' => 'ネパールの若者・学校・専門人材に、確かな語学教育、文化理解、信頼できる進路・配属支援を提供します。',
		),
		array( 'en' => 'Our Vision', 'ja' => 'ビジョン' ),
		array( 'en' => 'The Trusted Nepal ↔ Japan Bridge', 'ja' => '信頼されるネパール ↔ 日本の架け橋' ),
		array(
			'en' => 'Be the benchmark cross-border group connecting Nepal’s brightest talent and educational institutions with Japan’s future.',
			'ja' => 'ネパールの優秀な人材・教育機関と日本の未来を結ぶ、国境を越えた信頼の基準となる企業グループを目指します。',
		),
		array( 'en' => 'Our Accountability', 'ja' => '責任体制' ),
		array( 'en' => 'On-Ground Care in Both Nations', 'ja' => '両国での現地ケア体制' ),
		array(
			'en' => 'Coordinated teams in Bagbazar HQ and Japan ensure continuous supervision, partner responsiveness, and long-term student confidence.',
			'ja' => 'バグバザール本社と日本拠点の連携チームが、継続的な見守り、提携先との迅速な対応、長期的な安心を支えます。',
		),
		array( 'en' => 'Kathmandu ↔ Japan Corporate Pillars', 'ja' => 'カトマンズ ↔ 日本 企業理念の柱' ),
		array( 'en' => 'Built for Cross-Border Clarity & Care', 'ja' => '国境を越えた透明性と丁寧なサポートのために' ),
		array(
			'en' => 'Every division operates under shared standards of transparent documentation, bilingual guidance, and institutional accountability.',
			'ja' => 'すべての事業部門が、透明な書類手続き・バイリンガル案内・組織的な説明責任という共通基準のもとで運営されています。',
		),
		array( 'en' => 'Binational Leadership', 'ja' => '二国間体制のリーダーシップ' ),
		array(
			'en' => 'Coordinated teams across Bagbazar, Kathmandu and partner hubs in Tokyo, Kyoto, and Osaka.',
			'ja' => 'カトマンズ・バグバザールと東京・京都・大阪の提携拠点を結ぶ連携チーム体制。',
		),
		array( 'en' => 'Structured Pathways', 'ja' => '体系的な進路設計' ),
		array(
			'en' => 'Verified Japanese schools, curriculum-aligned student tours, and clear milestone checklists from day one.',
			'ja' => '認定日本語学校、カリキュラム連動型ツアー、初日から明確な段階別チェックリスト。',
		),
		array( 'en' => 'People-First Partnerships', 'ja' => '人中心のパートナーシップ' ),
		array(
			'en' => 'In-depth cultural orientation and trusted SSW collaboration with Sylvia Manpower for lasting readiness.',
			'ja' => '充実した文化オリエンテーションと、持続的な適応を支えるSylvia Manpowerとの信頼のSSW提携。',
		),
		array( 'en' => 'Institutional & Student Partnerships', 'ja' => '教育機関・法人・留学提携' ),
		array( 'en' => 'Want to partner with Khakehashi Group?', 'ja' => 'カケハシグループとの提携をご検討ですか？' ),
		array(
			'en' => 'Reach our Kathmandu headquarters in Bagbazar for institutional partnerships, school tour proposals, or student counseling.',
			'ja' => '教育機関との提携、学校ツアーのご提案、留学カウンセリングについては、カトマンズ・バグバザール本社までお問い合わせください。',
		),
		array( 'en' => 'Contact Headquarters', 'ja' => '本社へお問い合わせ' ),
		array( 'en' => 'All Portals', 'ja' => '全ポータル一覧' ),
		// Contact Page
		array( 'en' => 'Kathmandu Headquarters', 'ja' => 'カトマンズ本社' ),
		array( 'en' => 'Contact Khakehashi Group', 'ja' => 'カケハシグループへのお問い合わせ' ),
		array(
			'en' => 'Connect with our Kathmandu office or jump directly to our Education, Educational Tours, or SSW desks.',
			'ja' => 'カトマンズ本社へのご連絡、または教育・教育ツアー・SSW各窓口へ直接アクセスできます。',
		),
		array( 'en' => 'Education Desk', 'ja' => '教育事業窓口' ),
		array( 'en' => 'WhatsApp & Student Counseling', 'ja' => 'WhatsApp・留学カウンセリング' ),
		array( 'en' => 'School & College Proposals', 'ja' => '学校・大学ツアーのご相談' ),
		array( 'en' => 'Grades 8–12 Japan Itineraries', 'ja' => '8〜12年生向け日本研修日程' ),
		array( 'en' => 'ssw.khakehashi.com', 'ja' => 'ssw.khakehashi.com' ),
		array( 'en' => 'Sylvia Manpower SSW Portal', 'ja' => 'Sylvia Manpower SSWポータル' ),
		array( 'en' => 'Corporate Inquiry', 'ja' => '法人・総合お問い合わせ' ),
		array( 'en' => 'Send Us a Message', 'ja' => 'メッセージを送る' ),
		array( 'en' => 'Full Name', 'ja' => 'お名前' ),
		array( 'en' => 'Your Name', 'ja' => 'お名前を入力' ),
		array( 'en' => 'Email Address', 'ja' => 'メールアドレス' ),
		array( 'en' => 'you@example.com', 'ja' => 'you@example.com' ),
		array( 'en' => 'Your Message', 'ja' => 'お問い合わせ内容' ),
		array( 'en' => 'Send Message', 'ja' => '送信する' ),
		array( 'en' => 'Head Office', 'ja' => '本社案内' ),
		array( 'en' => 'Visit Our Bagbazar Office', 'ja' => 'バグバザール本社へのアクセス' ),
		array( 'en' => 'Address', 'ja' => '所在地' ),
		array( 'en' => 'Bagbazar Purple House 2nd Floor, Kathmandu, Nepal', 'ja' => 'ネパール・カトマンズ バグバザール パープルハウス2階' ),
		array( 'en' => 'Phone / WhatsApp', 'ja' => '電話 / WhatsApp' ),
		array( 'en' => 'Email', 'ja' => 'メール' ),
		array( 'en' => 'Sun – Fri · 9:00 AM – 5:30 PM NPT', 'ja' => '日〜金 · 9:00 〜 17:30（ネパール時間）' ),
		array( 'en' => 'Bagbazar, Kathmandu · Interactive Map', 'ja' => 'カトマンズ・バグバザール · インタラクティブ地図' ),
		// Footer
		array(
			'en' => 'Connecting Nepal and Japan through trusted education consultancy, structured educational tours, and SSW talent preparation.',
			'ja' => '信頼できる留学コンサルティング、体系的な教育ツアー、SSW人材育成を通じてネパールと日本をつなぎます。',
		),
		array( 'en' => 'Our Divisions', 'ja' => '事業部門' ),
		array( 'en' => 'Group Pages & Office', 'ja' => 'グループ案内・本社' ),
		array( 'en' => 'Contact & Kathmandu HQ', 'ja' => 'お問い合わせ・カトマンズ本社' ),
		array( 'en' => 'Bagbazar Purple House 2nd Floor, Kathmandu · +977 976-8582326', 'ja' => 'カトマンズ・バグバザール パープルハウス2階 · +977 976-8582326' ),
		array( 'en' => 'Education Socials', 'ja' => '教育公式SNS' ),
		array( 'en' => 'Educational Tours Socials', 'ja' => '教育ツアー公式SNS' ),
		array( 'en' => 'SSW Channels', 'ja' => 'SSW公式窓口' ),
		array( 'en' => 'Instagram', 'ja' => 'Instagram' ),
		array( 'en' => 'TikTok', 'ja' => 'TikTok' ),
		array( 'en' => 'Facebook', 'ja' => 'Facebook' ),
		array( 'en' => 'SSW Portal', 'ja' => 'SSWポータル' ),
		array( 'en' => 'Education & SSW WhatsApp', 'ja' => '教育・SSW WhatsApp' ),
		array( 'en' => 'Tours WhatsApp', 'ja' => 'ツアー WhatsApp' ),
		array( 'en' => 'SSW Desk WhatsApp', 'ja' => 'SSW窓口 WhatsApp' ),
		array( 'en' => 'Connect', 'ja' => '相談する' ),
		array( 'en' => 'Close', 'ja' => '閉じる' ),
		array( 'en' => '© ' . $cur_year . ' Khakehashi Group. All rights reserved.', 'ja' => '© ' . $cur_year . ' カケハシグループ. All rights reserved.' ),
		array( 'en' => 'Back to Top', 'ja' => 'トップへ戻る' ),
		array( 'en' => 'Back to top', 'ja' => 'トップへ戻る' ),
	);
}

function kh_purge_stale_maingate_ja_cache() {
	if ( get_option( 'kh_maingate_ja_cache_purged_v2' ) ) {
		return;
	}
	$cache = get_option( 'kh_edu_ja_cache_v1', array() );
	if ( is_array( $cache ) && ! empty( $cache ) ) {
		$changed = false;
		foreach ( kh_get_maingate_curated_phrases() as $row ) {
			$en_raw  = (string) ( $row['en'] ?? '' );
			$en_norm = trim( (string) preg_replace( '/\s+/u', ' ', $en_raw ) );
			foreach ( array( md5( $en_raw ), md5( $en_norm ) ) as $h ) {
				if ( isset( $cache[ $h ] ) ) {
					unset( $cache[ $h ] );
					$changed = true;
				}
			}
		}
		if ( $changed ) {
			update_option( 'kh_edu_ja_cache_v1', $cache, false );
		}
	}
	update_option( 'kh_maingate_ja_cache_purged_v2', '1', false );
}
add_action( 'init', 'kh_purge_stale_maingate_ja_cache', 25 );

function kh_get_edu_translator_defaults() {
	$base_phrases = array(
		array( 'en' => 'Home', 'ja' => 'ホーム' ),
		array( 'en' => 'Study in Japan', 'ja' => '日本留学' ),
		array( 'en' => 'Work in Japan', 'ja' => '日本で働く' ),
		array( 'en' => 'Services', 'ja' => 'サービス' ),
		array( 'en' => 'Our Services', 'ja' => '私たちのサービス' ),
		array( 'en' => 'Stories', 'ja' => '留学生の声' ),
		array( 'en' => 'Student Stories', 'ja' => '留学生の声' ),
		array( 'en' => 'About', 'ja' => '会社概要' ),
		array( 'en' => 'Contact', 'ja' => 'お問い合わせ' ),
		array( 'en' => 'Apply Now', 'ja' => '今すぐ申し込む' ),
		array( 'en' => 'Book Free Demo Class', 'ja' => '無料体験レッスンを予約' ),
		array( 'en' => 'Get Free Counseling', 'ja' => '無料カウンセリングを受ける' ),
		array( 'en' => 'Japanese Language Classes in Kathmandu', 'ja' => 'カトマンズの日本語クラス' ),
		array( 'en' => 'Upcoming Japan Intakes', 'ja' => '日本の入学時期' ),
		array( 'en' => 'All Intakes', 'ja' => 'すべての入学時期' ),
		array( 'en' => 'Open Now', 'ja' => '受付中' ),
		array( 'en' => 'Upcoming', 'ja' => '次回募集' ),
		array( 'en' => 'Study Destinations', 'ja' => '留学先の都市' ),
		array( 'en' => 'Study in Japan vs Work in Japan', 'ja' => '日本留学 vs 日本就労の比較' ),
		array( 'en' => 'Essential Document Checklist', 'ja' => '必要書類チェックリスト' ),
		array( 'en' => 'Frequently Asked Questions', 'ja' => 'よくある質問' ),
		array( 'en' => 'Educational Tours', 'ja' => '教育ツアー' ),
		array( 'en' => 'Programmes', 'ja' => 'プログラム' ),
		array( 'en' => 'Destinations', 'ja' => '目的地' ),
		array( 'en' => 'Plan Your Tour', 'ja' => 'ツアーを計画' ),
		array( 'en' => 'Safety & Info', 'ja' => '安全と情報' ),
		array( 'en' => 'Resources', 'ja' => 'リソース' ),
		array( 'en' => 'Contact Us', 'ja' => 'お問い合わせ' ),
		array( 'en' => 'Request a Proposal', 'ja' => '見積もりを依頼' ),
		array( 'en' => 'Explore Programmes', 'ja' => 'プログラムを見る' ),
		array( 'en' => 'From Neon Streets to Ancient Shrines', 'ja' => 'ネオン輝く街から古社寺まで' ),
	);

	return array(
		'enabled'          => '1',
		'enable_education' => '1',
		'enable_travel'    => '1',
		'enable_maingate'  => '1',
		'mode'             => 'hybrid', // 'hybrid' | 'auto' | 'custom'
		'phrases'          => array_merge( $base_phrases, kh_get_maingate_curated_phrases() ),
		'en_overrides'     => array(),
		'ja_overrides'     => array(),
	);
}

function kh_sanitize_override_map( $raw_map ) {
	$clean = array();
	if ( ! is_array( $raw_map ) ) {
		return $clean;
	}
	foreach ( $raw_map as $k => $v ) {
		if ( ! is_scalar( $k ) || ! is_scalar( $v ) ) {
			continue;
		}
		$ck = trim( (string) preg_replace( '/\s+/u', ' ', sanitize_textarea_field( (string) $k ) ) );
		$cv = trim( sanitize_textarea_field( (string) $v ) );
		if ( '' !== $ck && '' !== $cv ) {
			$clean[ $ck ] = $cv;
		}
	}
	return $clean;
}

function kh_merge_curated_maingate_phrases( $phrases ) {
	if ( ! is_array( $phrases ) ) {
		$phrases = array();
	}
	$seen = array();
	foreach ( $phrases as $row ) {
		if ( ! is_array( $row ) || empty( $row['en'] ) ) {
			continue;
		}
		$k          = strtolower( trim( (string) preg_replace( '/\s+/u', ' ', (string) $row['en'] ) ) );
		$seen[ $k ] = true;
	}
	foreach ( kh_get_maingate_curated_phrases() as $cur ) {
		$ck = strtolower( trim( (string) preg_replace( '/\s+/u', ' ', (string) $cur['en'] ) ) );
		if ( '' !== $ck && ! isset( $seen[ $ck ] ) ) {
			$phrases[]   = $cur;
			$seen[ $ck ] = true;
		}
	}
	return $phrases;
}

function kh_get_edu_translator_settings() {
	$defaults = kh_get_edu_translator_defaults();
	$saved    = get_option( 'kh_edu_translator_settings', array() );
	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	$mode = isset( $saved['mode'] ) ? (string) $saved['mode'] : 'hybrid';
	if ( ! in_array( $mode, array( 'hybrid', 'auto', 'custom' ), true ) ) {
		$mode = 'hybrid';
	}

	$phrases = ( ! empty( $saved['phrases'] ) && is_array( $saved['phrases'] ) )
		? kh_merge_curated_maingate_phrases( $saved['phrases'] )
		: $defaults['phrases'];

	return array(
		'enabled'          => isset( $saved['enabled'] ) ? (string) $saved['enabled'] : $defaults['enabled'],
		'enable_education' => isset( $saved['enable_education'] ) ? (string) $saved['enable_education'] : $defaults['enable_education'],
		'enable_travel'    => isset( $saved['enable_travel'] ) ? (string) $saved['enable_travel'] : $defaults['enable_travel'],
		'enable_maingate'  => isset( $saved['enable_maingate'] ) ? (string) $saved['enable_maingate'] : $defaults['enable_maingate'],
		'mode'             => $mode,
		'phrases'          => $phrases,
		'en_overrides'     => ( isset( $saved['en_overrides'] ) && is_array( $saved['en_overrides'] ) ) ? $saved['en_overrides'] : $defaults['en_overrides'],
		'ja_overrides'     => ( isset( $saved['ja_overrides'] ) && is_array( $saved['ja_overrides'] ) ) ? $saved['ja_overrides'] : $defaults['ja_overrides'],
	);
}

function kh_get_edu_visual_media() {
	$saved = get_option( 'kh_edu_visual_media_v1', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array(
		'images'      => ( isset( $saved['images'] ) && is_array( $saved['images'] ) ) ? $saved['images'] : array(),
		'backgrounds' => ( isset( $saved['backgrounds'] ) && is_array( $saved['backgrounds'] ) ) ? $saved['backgrounds'] : array(),
		'maps'        => ( isset( $saved['maps'] ) && is_array( $saved['maps'] ) ) ? $saved['maps'] : array(),
		'links'       => ( isset( $saved['links'] ) && is_array( $saved['links'] ) ) ? $saved['links'] : array(),
	);
}

function kh_is_translator_active_for_current_site() {
	$s = kh_get_edu_translator_settings();
	if ( '1' !== $s['enabled'] ) {
		return false;
	}
	if ( ( function_exists( 'kh_is_maingate_template' ) && kh_is_maingate_template() ) || is_front_page() ) {
		return '1' === $s['enable_maingate'];
	}
	if ( function_exists( 'kh_is_travel_template' ) && kh_is_travel_template() ) {
		return '1' === $s['enable_travel'];
	}
	return '1' === $s['enable_education'];
}

function kh_sanitize_edu_translator_settings( $input ) {
	$defaults = kh_get_edu_translator_defaults();
	$existing = get_option( 'kh_edu_translator_settings', array() );
	if ( ! is_array( $existing ) ) {
		$existing = array();
	}
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$mode = isset( $input['mode'] ) ? sanitize_key( wp_unslash( $input['mode'] ) ) : 'hybrid';
	if ( ! in_array( $mode, array( 'hybrid', 'auto', 'custom' ), true ) ) {
		$mode = 'hybrid';
	}

	$clean = array(
		'enabled'          => ! empty( $input['enabled'] ) ? '1' : '0',
		'enable_education' => ! empty( $input['enable_education'] ) ? '1' : '0',
		'enable_travel'    => ! empty( $input['enable_travel'] ) ? '1' : '0',
		'enable_maingate'  => ! empty( $input['enable_maingate'] ) ? '1' : '0',
		'mode'             => $mode,
		'phrases'          => array(),
		'en_overrides'     => array(),
		'ja_overrides'     => array(),
	);

	// Accept both `phrases_json` (WP Admin form save) and direct `phrases` array (AJAX save).
	if ( isset( $input['phrases_json'] ) && is_string( $input['phrases_json'] ) ) {
		$decoded = json_decode( wp_unslash( $input['phrases_json'] ), true );
		if ( is_array( $decoded ) ) {
			foreach ( $decoded as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$en = isset( $row['en'] ) ? trim( sanitize_textarea_field( (string) $row['en'] ) ) : '';
				if ( '' === $en ) {
					continue;
				}
				$clean['phrases'][] = array(
					'en' => $en,
					'ja' => isset( $row['ja'] ) ? trim( sanitize_textarea_field( (string) $row['ja'] ) ) : '',
				);
			}
		}
	} elseif ( isset( $input['phrases'] ) && is_array( $input['phrases'] ) ) {
		foreach ( $input['phrases'] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$en = isset( $row['en'] ) ? trim( sanitize_textarea_field( (string) $row['en'] ) ) : '';
			if ( '' === $en ) {
				continue;
			}
			$clean['phrases'][] = array(
				'en' => $en,
				'ja' => isset( $row['ja'] ) ? trim( sanitize_textarea_field( (string) $row['ja'] ) ) : '',
			);
		}
	} elseif ( ! empty( $existing['phrases'] ) && is_array( $existing['phrases'] ) ) {
		$clean['phrases'] = $existing['phrases'];
	}

	if ( empty( $clean['phrases'] ) ) {
		$clean['phrases'] = $defaults['phrases'];
	}

	// Sanitize direct `en_overrides` / `en_overrides_json`, or preserve existing when omitted.
	if ( isset( $input['en_overrides'] ) && is_array( $input['en_overrides'] ) ) {
		$clean['en_overrides'] = kh_sanitize_override_map( $input['en_overrides'] );
	} elseif ( isset( $input['en_overrides_json'] ) && is_string( $input['en_overrides_json'] ) ) {
		$decoded_en = json_decode( wp_unslash( $input['en_overrides_json'] ), true );
		$clean['en_overrides'] = is_array( $decoded_en ) ? kh_sanitize_override_map( $decoded_en ) : array();
	} elseif ( isset( $existing['en_overrides'] ) && is_array( $existing['en_overrides'] ) ) {
		$clean['en_overrides'] = kh_sanitize_override_map( $existing['en_overrides'] );
	}

	// Sanitize direct `ja_overrides` / `ja_overrides_json`, or preserve existing when omitted.
	if ( isset( $input['ja_overrides'] ) && is_array( $input['ja_overrides'] ) ) {
		$clean['ja_overrides'] = kh_sanitize_override_map( $input['ja_overrides'] );
	} elseif ( isset( $input['ja_overrides_json'] ) && is_string( $input['ja_overrides_json'] ) ) {
		$decoded_ja = json_decode( wp_unslash( $input['ja_overrides_json'] ), true );
		$clean['ja_overrides'] = is_array( $decoded_ja ) ? kh_sanitize_override_map( $decoded_ja ) : array();
	} elseif ( isset( $existing['ja_overrides'] ) && is_array( $existing['ja_overrides'] ) ) {
		$clean['ja_overrides'] = kh_sanitize_override_map( $existing['ja_overrides'] );
	}

	return $clean;
}

/* ============================================================================
 * 1B. ENQUEUE WORDPRESS MEDIA LIBRARY FOR LOGGED-IN EDITORS ON FRONTEND
 * ============================================================================ */

function kh_enqueue_edu_translator_media() {
	if ( is_user_logged_in() && current_user_can( 'edit_pages' ) && kh_is_translator_active_for_current_site() ) {
		wp_enqueue_media();
	}
}
add_action( 'wp_enqueue_scripts', 'kh_enqueue_edu_translator_media' );

/* ============================================================================
 * 2. PARALLEL `curl_multi` TWO-WAY AUTO-TRANSLATION ENGINE (EN <-> JA, CACHED)
 * ============================================================================ */

function kh_tr_is_local_host() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( (string) $_SERVER['HTTP_HOST'] ) : '';
	return ( false !== strpos( $host, 'localhost' ) || false !== strpos( $host, '127.0.0.1' ) || false !== strpos( $host, '.local' ) );
}

function kh_tr_parse_gtx_json( $raw_body ) {
	if ( ! is_string( $raw_body ) || '' === $raw_body ) {
		return '';
	}
	$body = json_decode( $raw_body, true );
	if ( ! is_array( $body ) || ! isset( $body[0] ) || ! is_array( $body[0] ) ) {
		return '';
	}
	$out = '';
	foreach ( $body[0] as $seg ) {
		if ( is_array( $seg ) && isset( $seg[0] ) ) {
			$out .= (string) $seg[0];
		}
	}
	$out = preg_replace( '/<\/?g[^>]*>/iu', '', $out );
	return trim( (string) $out );
}

function kh_tr_split_bytes_utf8( $str, $max_bytes = 600 ) {
	$str = (string) $str;
	if ( strlen( $str ) <= $max_bytes ) {
		return array( $str );
	}
	$chunks = array();
	$len    = mb_strlen( $str, 'UTF-8' );
	$buf    = '';
	for ( $i = 0; $i < $len; $i++ ) {
		$ch = mb_substr( $str, $i, 1, 'UTF-8' );
		if ( '' !== $buf && ( strlen( $buf ) + strlen( $ch ) ) > $max_bytes ) {
			$chunks[] = $buf;
			$buf      = $ch;
		} else {
			$buf .= $ch;
		}
	}
	if ( '' !== $buf ) {
		$chunks[] = $buf;
	}
	return $chunks;
}

function kh_tr_call_gtx_single( $text, $sl = 'en', $tl = 'ja' ) {
	$sl        = ( 'ja' === $sl ) ? 'ja' : 'en';
	$tl        = ( 'en' === $tl ) ? 'en' : 'ja';
	$url       = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=' . rawurlencode( $sl ) . '&tl=' . rawurlencode( $tl ) . '&dt=t';
	$sslverify = ! kh_tr_is_local_host();

	if ( function_exists( 'curl_init' ) && ! get_transient( 'kh_tr_gtx_cooldown' ) ) {
		$ch = curl_init( $url );
		curl_setopt_array(
			$ch,
			array(
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_POST           => true,
				CURLOPT_POSTFIELDS     => 'q=' . rawurlencode( $text ),
				CURLOPT_SSL_VERIFYPEER => $sslverify,
				CURLOPT_SSL_VERIFYHOST => $sslverify ? 2 : 0,
				CURLOPT_TIMEOUT        => 6,
				CURLOPT_CONNECTTIMEOUT => 3,
				CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
			)
		);
		$res  = curl_exec( $ch );
		$code = (int) curl_getinfo( $ch, CURLINFO_HTTP_CODE );
		curl_close( $ch );
		if ( 429 === $code || 302 === $code ) {
			set_transient( 'kh_tr_gtx_cooldown', 1, 120 );
		} elseif ( 200 === $code && is_string( $res ) ) {
			$tr = kh_tr_parse_gtx_json( $res );
			if ( '' !== $tr ) {
				return $tr;
			}
		}
	}

	// Fallback: MyMemory API for single strings <= 450 bytes.
	if ( strlen( $text ) <= 450 && ! get_transient( 'kh_tr_mm_cooldown' ) ) {
		$mm_url = add_query_arg( array( 'q' => $text, 'langpair' => $sl . '|' . $tl ), 'https://api.mymemory.translated.net/get' );
		$mm_res = wp_remote_get( $mm_url, array( 'timeout' => 5, 'sslverify' => $sslverify ) );
		if ( ! is_wp_error( $mm_res ) ) {
			$mm_code = (int) wp_remote_retrieve_response_code( $mm_res );
			if ( 429 === $mm_code ) {
				set_transient( 'kh_tr_mm_cooldown', 1, 300 );
			} elseif ( 200 === $mm_code ) {
				$mm_json = json_decode( wp_remote_retrieve_body( $mm_res ), true );
				$mm_txt  = isset( $mm_json['responseData']['translatedText'] ) ? trim( (string) $mm_json['responseData']['translatedText'] ) : '';
				if ( '' !== $mm_txt && false === stripos( $mm_txt, 'MYMEMORY WARNING' ) ) {
					return $mm_txt;
				}
			}
		}
	}

	return '';
}

function kh_tr_translate_batch_parallel( $strings, $sl = 'en', $tl = 'ja' ) {
	$sl        = ( 'ja' === $sl ) ? 'ja' : 'en';
	$tl        = ( 'en' === $tl ) ? 'en' : 'ja';
	$url       = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=' . rawurlencode( $sl ) . '&tl=' . rawurlencode( $tl ) . '&dt=t';
	$sslverify = ! kh_tr_is_local_host();
	$out       = array();

	if ( empty( $strings ) ) {
		return $out;
	}

	// 1. Fast 1-HTTP-call newline batching (avoids 20+ concurrent requests getting throttled by Google!).
	$single_line = array();
	$multi_line  = array();
	foreach ( $strings as $s ) {
		if ( false === strpos( $s, "\n" ) && false === strpos( $s, "\r" ) ) {
			$single_line[] = $s;
		} else {
			$multi_line[] = $s;
		}
	}

	if ( ! empty( $single_line ) ) {
		$combined_out = kh_tr_call_gtx_single( implode( "\n", $single_line ), $sl, $tl );
		if ( '' !== $combined_out ) {
			$lines = preg_split( '/\r\n|\r|\n/u', $combined_out );
			if ( is_array( $lines ) && count( $lines ) === count( $single_line ) ) {
				foreach ( $single_line as $idx => $orig ) {
					$tr = trim( (string) $lines[ $idx ] );
					if ( '' !== $tr ) {
						$out[ $orig ] = $tr;
					}
				}
			}
		}
	}

	// 2. Any remaining untranslated strings run in small polite chunks of 5 via curl_multi.
	$remaining = array();
	foreach ( $strings as $s ) {
		if ( ! isset( $out[ $s ] ) ) {
			$remaining[] = $s;
		}
	}

	if ( ! empty( $remaining ) && ! get_transient( 'kh_tr_gtx_cooldown' ) && function_exists( 'curl_multi_init' ) && function_exists( 'curl_init' ) ) {
		foreach ( array_chunk( $remaining, 5 ) as $chunk ) {
			$mh      = curl_multi_init();
			$handles = array();
			foreach ( $chunk as $idx => $txt ) {
				$ch = curl_init( $url );
				curl_setopt_array(
					$ch,
					array(
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_POST           => true,
						CURLOPT_POSTFIELDS     => 'q=' . rawurlencode( $txt ),
						CURLOPT_SSL_VERIFYPEER => $sslverify,
						CURLOPT_SSL_VERIFYHOST => $sslverify ? 2 : 0,
						CURLOPT_TIMEOUT        => 10,
						CURLOPT_CONNECTTIMEOUT => 6,
						CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
					)
				);
				curl_multi_add_handle( $mh, $ch );
				$handles[ $idx ] = array( 'ch' => $ch, 'txt' => $txt );
			}
			$running = null;
			do {
				$status = curl_multi_exec( $mh, $running );
				if ( $running ) {
					curl_multi_select( $mh, 0.2 );
				}
			} while ( $running && CURLM_OK === $status );

			foreach ( $handles as $h ) {
				$code = (int) curl_getinfo( $h['ch'], CURLINFO_HTTP_CODE );
				$raw  = curl_multi_getcontent( $h['ch'] );
				if ( 200 === $code ) {
					$tr = kh_tr_parse_gtx_json( $raw );
					if ( '' !== $tr ) {
						$out[ $h['txt'] ] = $tr;
					}
				}
				curl_multi_remove_handle( $mh, $h['ch'] );
				curl_close( $h['ch'] );
			}
			curl_multi_close( $mh );
		}
	}

	return $out;
}

function kh_handle_edu_auto_translate() {
	if ( ! check_ajax_referer( 'kh_edu_tr_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Invalid nonce.' ), 403 );
	}
	if ( function_exists( 'kh_check_rate_limit' ) && ! kh_check_rate_limit( 'edu_translate', 200, 300 ) ) {
		wp_send_json_error( array( 'message' => 'Rate limit exceeded.' ), 429 );
	}

	$raw_tl = isset( $_POST['target_lang'] ) ? sanitize_key( wp_unslash( $_POST['target_lang'] ) ) : 'ja';
	$tl     = ( 'en' === $raw_tl ) ? 'en' : 'ja';
	$sl     = ( 'en' === $tl ) ? 'ja' : 'en';

	$raw_texts = isset( $_POST['texts'] ) ? wp_unslash( $_POST['texts'] ) : '';
	$texts     = is_string( $raw_texts ) ? json_decode( $raw_texts, true ) : array();
	if ( ! is_array( $texts ) || empty( $texts ) ) {
		wp_send_json_success( array( 'translations' => array() ) );
	}

	$clean_texts = array();
	foreach ( $texts as $item ) {
		if ( ! is_scalar( $item ) ) {
			continue;
		}
		$t = trim( (string) $item );
		if ( '' !== $t ) {
			$clean_texts[] = $t;
		}
	}
	$texts = array_slice( array_values( array_unique( $clean_texts ) ), 0, 35 );

	$cache_option = ( 'en' === $tl ) ? 'kh_edu_en_cache_v1' : 'kh_edu_ja_cache_v1';
	$cache        = get_option( $cache_option, array() );
	if ( ! is_array( $cache ) ) {
		$cache = array();
	}

	// Build two-way manual dictionary lookup from saved `phrases` when not in `auto` mode.
	$settings        = kh_get_edu_translator_settings();
	$manual_lookup   = array();
	if ( 'auto' !== $settings['mode'] && ! empty( $settings['phrases'] ) ) {
		foreach ( $settings['phrases'] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$r_en = trim( (string) preg_replace( '/\s+/u', ' ', (string) ( $row['en'] ?? '' ) ) );
			$r_ja = trim( (string) preg_replace( '/\s+/u', ' ', (string) ( $row['ja'] ?? '' ) ) );
			if ( 'en' === $tl && '' !== $r_ja && '' !== $r_en ) {
				$manual_lookup[ $r_ja ] = $r_en;
			} elseif ( 'ja' === $tl && '' !== $r_en && '' !== $r_ja ) {
				$manual_lookup[ strtolower( $r_en ) ] = $r_ja;
			}
		}
	}

	$results  = array();
	$to_fetch = array();
	$long_map = array();

	foreach ( $texts as $t ) {
		if ( strlen( $t ) > 4000 ) {
			continue;
		}
		$norm_t = trim( (string) preg_replace( '/\s+/u', ' ', $t ) );
		if ( 'en' === $tl && isset( $manual_lookup[ $norm_t ] ) ) {
			$results[ $t ] = $manual_lookup[ $norm_t ];
			continue;
		}
		if ( 'ja' === $tl && isset( $manual_lookup[ strtolower( $norm_t ) ] ) ) {
			$results[ $t ] = $manual_lookup[ strtolower( $norm_t ) ];
			continue;
		}

		$hash = md5( $t );
		if ( isset( $cache[ $hash ] ) && '' !== $cache[ $hash ] ) {
			$results[ $t ] = $cache[ $hash ];
		} elseif ( strlen( $t ) > 700 ) {
			$split_regex = ( 'ja' === $sl ) ? '/(?<=[。！？.!?])\s*/u' : '/(?<=[.!?])\s+/u';
			$sentences   = preg_split( $split_regex, $t, -1, PREG_SPLIT_NO_EMPTY );
			if ( ! is_array( $sentences ) || empty( $sentences ) ) {
				$sentences = array( $t );
			}
			$parts = array();
			foreach ( $sentences as $sn ) {
				if ( strlen( $sn ) > 650 ) {
					foreach ( kh_tr_split_bytes_utf8( $sn, 600 ) as $sub ) {
						$parts[] = $sub;
					}
				} else {
					$parts[] = $sn;
				}
			}

			$chunks = array();
			$buf    = '';
			$sep    = ( 'ja' === $sl ) ? '' : ' ';
			foreach ( $parts as $sn ) {
				if ( '' !== $buf && ( strlen( $buf ) + strlen( $sn ) + strlen( $sep ) ) > 650 ) {
					$chunks[] = $buf;
					$buf      = $sn;
				} else {
					$buf = ( '' === $buf ) ? $sn : ( $buf . $sep . $sn );
				}
			}
			if ( '' !== $buf ) {
				$chunks[] = $buf;
			}
			if ( ! empty( $chunks ) ) {
				$long_map[ $t ] = $chunks;
				foreach ( $chunks as $ck ) {
					$ck_hash = md5( $ck );
					if ( isset( $cache[ $ck_hash ] ) && '' !== $cache[ $ck_hash ] ) {
						$results[ $ck ] = $cache[ $ck_hash ];
					} else {
						$to_fetch[] = $ck;
					}
				}
			}
		} else {
			$to_fetch[] = $t;
		}
	}

	if ( ! empty( $to_fetch ) ) {
		$fetched = kh_tr_translate_batch_parallel( array_values( array_unique( $to_fetch ) ), $sl, $tl );
		if ( ! empty( $fetched ) ) {
			foreach ( $fetched as $orig => $tr ) {
				$results[ $orig ]      = $tr;
				$cache[ md5( $orig ) ] = $tr;
			}
		}
	}

	if ( ! empty( $long_map ) ) {
		$rejoin_glue = ( 'en' === $tl ) ? ' ' : '';
		foreach ( $long_map as $full => $chunks ) {
			$joined = array();
			$ok     = true;
			foreach ( $chunks as $ck ) {
				if ( ! empty( $results[ $ck ] ) ) {
					$joined[] = $results[ $ck ];
				} else {
					$ok = false;
					break;
				}
			}
			if ( $ok && ! empty( $joined ) ) {
				$full_tr               = trim( implode( $rejoin_glue, $joined ) );
				$results[ $full ]      = $full_tr;
				$cache[ md5( $full ) ] = $full_tr;
			}
		}
	}

	if ( ! empty( $to_fetch ) || ! empty( $long_map ) ) {
		if ( count( $cache ) > 3000 ) {
			$cache = array_slice( $cache, -3000, null, true );
		}
		update_option( $cache_option, $cache, false );
	}

	wp_send_json_success( array( 'translations' => $results ) );
}
add_action( 'wp_ajax_kh_edu_auto_translate', 'kh_handle_edu_auto_translate' );
add_action( 'wp_ajax_nopriv_kh_edu_auto_translate', 'kh_handle_edu_auto_translate' );

/* ============================================================================
 * 3. VISUAL CLICK-TO-EDIT SAVE HANDLERS (TEXT + IMAGES + BACKGROUNDS)
 * ============================================================================ */

function kh_handle_save_inline_ja() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_send_json_error( array( 'message' => 'Permission denied.' ), 403 );
	}
	if ( ! check_ajax_referer( 'kh_edu_inline_ja_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Invalid security token.' ), 403 );
	}

	$lang      = isset( $_POST['lang'] ) ? sanitize_key( wp_unslash( $_POST['lang'] ) ) : 'ja';
	$lang      = ( 'en' === $lang ) ? 'en' : 'ja';
	$orig_lang = isset( $_POST['orig_lang'] ) ? sanitize_key( wp_unslash( $_POST['orig_lang'] ) ) : 'en';
	$orig_lang = ( 'ja' === $orig_lang ) ? 'ja' : 'en';

	$source_raw = isset( $_POST['source'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['source'] ) ) ) : '';
	$en_raw     = isset( $_POST['en'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['en'] ) ) ) : '';
	$ja_raw     = isset( $_POST['ja'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['ja'] ) ) ) : '';

	$source = ( '' !== $source_raw ) ? $source_raw : $en_raw;
	$source = trim( (string) preg_replace( '/\s+/u', ' ', $source ) );

	if ( '' === $source ) {
		wp_send_json_error( array( 'message' => 'Missing source text.' ), 400 );
	}

	$settings = kh_get_edu_translator_settings();

	if ( 'en' === $lang ) {
		$new_en = isset( $_POST['value'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['value'] ) ) ) : $en_raw;
		if ( ! isset( $settings['en_overrides'] ) || ! is_array( $settings['en_overrides'] ) ) {
			$settings['en_overrides'] = array();
		}
		// Match case-insensitively on existing keys so updates don't duplicate.
		foreach ( array_keys( $settings['en_overrides'] ) as $k ) {
			if ( strtolower( (string) $k ) === strtolower( $source ) ) {
				unset( $settings['en_overrides'][ $k ] );
			}
		}
		if ( '' !== $new_en ) {
			$settings['en_overrides'][ $source ] = $new_en;
		}
		update_option( 'kh_edu_translator_settings', $settings );

		wp_send_json_success(
			array(
				'lang'   => 'en',
				'source' => $source,
				'value'  => $new_en,
				'en'     => $new_en,
				'total'  => count( $settings['en_overrides'] ),
			)
		);
	}

	$new_ja = isset( $_POST['value'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['value'] ) ) ) : $ja_raw;

	if ( 'ja' === $orig_lang ) {
		if ( ! isset( $settings['ja_overrides'] ) || ! is_array( $settings['ja_overrides'] ) ) {
			$settings['ja_overrides'] = array();
		}
		foreach ( array_keys( $settings['ja_overrides'] ) as $k ) {
			if ( trim( (string) $k ) === $source ) {
				unset( $settings['ja_overrides'][ $k ] );
			}
		}
		if ( '' !== $new_ja ) {
			$settings['ja_overrides'][ $source ] = $new_ja;
		}
		update_option( 'kh_edu_translator_settings', $settings );

		wp_send_json_success(
			array(
				'lang'      => 'ja',
				'orig_lang' => 'ja',
				'source'    => $source,
				'value'     => $new_ja,
				'ja'        => $new_ja,
				'total'     => count( $settings['ja_overrides'] ),
			)
		);
	}

	$phrases = isset( $settings['phrases'] ) && is_array( $settings['phrases'] ) ? $settings['phrases'] : array();
	$en_key  = strtolower( $source );
	$updated = false;

	foreach ( $phrases as $idx => $row ) {
		$row_key = strtolower( preg_replace( '/\s+/u', ' ', trim( (string) ( $row['en'] ?? '' ) ) ) );
		if ( $row_key === $en_key ) {
			if ( '' === $new_ja ) {
				unset( $phrases[ $idx ] );
			} else {
				$phrases[ $idx ]['ja'] = $new_ja;
			}
			$updated = true;
			break;
		}
	}

	if ( ! $updated && '' !== $new_ja ) {
		$phrases[] = array( 'en' => $source, 'ja' => $new_ja );
	}

	$settings['phrases'] = array_values( $phrases );
	update_option( 'kh_edu_translator_settings', $settings );

	wp_send_json_success(
		array(
			'lang'      => 'ja',
			'orig_lang' => 'en',
			'source'    => $source,
			'en'        => $source,
			'ja'        => $new_ja,
			'value'     => $new_ja,
			'total'     => count( $settings['phrases'] ),
		)
	);
}
add_action( 'wp_ajax_kh_edu_save_inline_ja', 'kh_handle_save_inline_ja' );

function kh_handle_save_visual_media() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_send_json_error( array( 'message' => 'Permission denied.' ), 403 );
	}
	if ( ! check_ajax_referer( 'kh_edu_inline_ja_nonce', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Invalid security token.' ), 403 );
	}

	$kind = isset( $_POST['kind'] ) ? sanitize_key( wp_unslash( $_POST['kind'] ) ) : '';
	if ( ! in_array( $kind, array( 'image', 'background', 'map', 'link' ), true ) ) {
		wp_send_json_error( array( 'message' => 'Invalid media kind.' ), 400 );
	}

	$key = isset( $_POST['key'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['key'] ) ) ) : '';
	if ( '' === $key ) {
		wp_send_json_error( array( 'message' => 'Missing media key.' ), 400 );
	}

	$raw_url = isset( $_POST['url'] ) ? trim( (string) wp_unslash( $_POST['url'] ) ) : '';
	$url     = ( '' !== $raw_url ) ? esc_url_raw( $raw_url, array( 'http', 'https', 'mailto', 'tel' ) ) : '';
	if ( 'link' === $kind && '' !== $raw_url && ( 0 === strpos( $raw_url, '/' ) || 0 === strpos( $raw_url, '#' ) ) ) {
		$url = sanitize_text_field( $raw_url );
	}
	$id  = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
	$alt = isset( $_POST['alt'] ) ? sanitize_text_field( wp_unslash( $_POST['alt'] ) ) : '';

	if ( 'map' === $kind && '' !== $url ) {
		$parts  = function_exists( 'wp_parse_url' ) ? wp_parse_url( $url ) : parse_url( $url );
		$scheme = isset( $parts['scheme'] ) ? strtolower( (string) $parts['scheme'] ) : '';
		$host   = isset( $parts['host'] ) ? strtolower( (string) $parts['host'] ) : '';
		$path   = isset( $parts['path'] ) ? (string) $parts['path'] : '';
		$valid  = ( 'https' === $scheme ) && (
			'maps.google.com' === $host
			|| ( in_array( $host, array( 'www.google.com', 'google.com' ), true ) && 0 === strpos( $path, '/maps' ) )
		);
		if ( ! $valid ) {
			wp_send_json_error( array( 'message' => 'Please enter a valid Google Maps embed URL, iframe code, or address.' ), 400 );
		}
	}

	$media  = kh_get_edu_visual_media();
	$bucket_map = array(
		'image'      => 'images',
		'background' => 'backgrounds',
		'map'        => 'maps',
		'link'       => 'links',
	);
	$bucket = $bucket_map[ $kind ];

	if ( '' === $url ) {
		unset( $media[ $bucket ][ $key ] );
	} else {
		if ( 'image' === $kind ) {
			$media['images'][ $key ] = array(
				'url' => $url,
				'alt' => $alt,
				'id'  => $id,
			);
		} elseif ( 'map' === $kind ) {
			$media['maps'][ $key ] = array(
				'url' => $url,
			);
		} elseif ( 'link' === $kind ) {
			$media['links'][ $key ] = array(
				'url' => $url,
			);
		} else {
			$media['backgrounds'][ $key ] = array(
				'url' => $url,
				'id'  => $id,
			);
		}
	}

	update_option( 'kh_edu_visual_media_v1', $media, true );

	wp_send_json_success(
		array(
			'kind'  => $kind,
			'key'   => $key,
			'url'   => $url,
			'alt'   => $alt,
			'id'    => $id,
			'media' => $media,
		)
	);
}
add_action( 'wp_ajax_kh_edu_save_visual_media', 'kh_handle_save_visual_media' );

/* ============================================================================
 * 4. GLOBAL ADMIN PAGE (`Site Translator`) — SETTINGS, OVERRIDES & RESET
 * ============================================================================ */

function kh_register_edu_translator_admin() {
	add_menu_page(
		'Site Translator',
		'Site Translator',
		'edit_pages',
		'kh-edu-translator',
		'kh_render_edu_translator_page',
		'dashicons-translation',
		29
	);
}
add_action( 'admin_menu', 'kh_register_edu_translator_admin' );

add_filter(
	'option_page_capability_kh_edu_translator_group',
	function () {
		return 'edit_pages';
	}
);

function kh_register_edu_translator_setting_init() {
	register_setting(
		'kh_edu_translator_group',
		'kh_edu_translator_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'kh_sanitize_edu_translator_settings',
			'default'           => kh_get_edu_translator_defaults(),
		)
	);
}
add_action( 'admin_init', 'kh_register_edu_translator_setting_init' );

function kh_handle_clear_ja_cache() {
	if ( ! current_user_can( 'edit_pages' ) || ! check_admin_referer( 'kh_clear_ja_cache' ) ) {
		wp_die( 'Unauthorized' );
	}
	delete_option( 'kh_edu_ja_cache_v1' );
	delete_option( 'kh_edu_en_cache_v1' );
	wp_safe_redirect( add_query_arg( array( 'page' => 'kh-edu-translator', 'cache_cleared' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_kh_clear_ja_cache', 'kh_handle_clear_ja_cache' );

function kh_handle_reset_visual_media() {
	if ( ! current_user_can( 'edit_pages' ) || ! check_admin_referer( 'kh_reset_visual_media' ) ) {
		wp_die( 'Unauthorized' );
	}
	$kind = isset( $_GET['kind'] ) ? sanitize_key( wp_unslash( $_GET['kind'] ) ) : '';
	$key  = isset( $_GET['media_key'] ) ? sanitize_text_field( wp_unslash( $_GET['media_key'] ) ) : '';

	if ( in_array( $kind, array( 'image', 'background' ), true ) && '' !== $key ) {
		$media  = kh_get_edu_visual_media();
		$bucket = ( 'image' === $kind ) ? 'images' : 'backgrounds';
		unset( $media[ $bucket ][ $key ] );
		update_option( 'kh_edu_visual_media_v1', $media, true );
	} else {
		delete_option( 'kh_edu_visual_media_v1' );
	}

	wp_safe_redirect( add_query_arg( array( 'page' => 'kh-edu-translator', 'media_reset' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_kh_reset_visual_media', 'kh_handle_reset_visual_media' );

function kh_render_edu_translator_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$s              = kh_get_edu_translator_settings();
	$ja_cache       = get_option( 'kh_edu_ja_cache_v1', array() );
	$en_cache       = get_option( 'kh_edu_en_cache_v1', array() );
	$ja_cache_count = is_array( $ja_cache ) ? count( $ja_cache ) : 0;
	$en_cache_count = is_array( $en_cache ) ? count( $en_cache ) : 0;
	$media          = kh_get_edu_visual_media();
	$img_overrides  = $media['images'];
	$bg_overrides   = $media['backgrounds'];
	?>
	<div class="wrap">
		<h1>Site Translator (EN &harr; 日本語) &amp; Visual Editor</h1>

		<div style="background:#f0fdf4;border-left:4px solid #16a34a;padding:14px 18px;margin:14px 0 18px;max-width:980px;border-radius:4px;">
			<strong>Visual Edit Mode (Text, Images &amp; Backgrounds):</strong>
			Visit any site page (e.g. <a href="<?php echo esc_url( home_url( '/universities-in-japan/' ) ); ?>" target="_blank">Universities in Japan</a>, <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" target="_blank">About</a>, <a href="<?php echo esc_url( home_url( '/travelsandtours/' ) ); ?>" target="_blank">Educational Tours</a>), choose <strong>EN</strong> or <strong>日本語</strong> in the header, then click the floating <strong>&#9998; Visual Edit</strong> bar at the bottom-left to edit text in either language, swap any <code>&lt;img&gt;</code>, or click <strong>Change Background</strong> on hero/banner sections!
		</div>

		<?php if ( ! empty( $_GET['cache_cleared'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>EN &harr; JP auto-translation caches cleared.</p></div>
		<?php endif; ?>
		<?php if ( ! empty( $_GET['media_reset'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Visual image/background override(s) reset.</p></div>
		<?php endif; ?>

		<form method="post" action="options.php" style="max-width:980px;">
			<?php settings_fields( 'kh_edu_translator_group' ); ?>
			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;margin-bottom:18px;">
				<table class="form-table">
					<tr>
						<th>Language Switcher</th>
						<td>
							<label style="display:block;margin-bottom:8px;">
								<input type="checkbox" name="kh_edu_translator_settings[enabled]" value="1" <?php checked( $s['enabled'], '1' ); ?> />
								<strong>Enable EN | 日本語 Switcher (Master Switch)</strong>
							</label>
							<label style="display:inline-block;margin-right:16px;">
								<input type="checkbox" name="kh_edu_translator_settings[enable_education]" value="1" <?php checked( $s['enable_education'], '1' ); ?> />
								Education Consultancy Site
							</label>
							<label style="display:inline-block;margin-right:16px;">
								<input type="checkbox" name="kh_edu_translator_settings[enable_travel]" value="1" <?php checked( $s['enable_travel'], '1' ); ?> />
								Educational Tours (Travel) Site
							</label>
							<label style="display:inline-block;">
								<input type="checkbox" name="kh_edu_translator_settings[enable_maingate]" value="1" <?php checked( $s['enable_maingate'], '1' ); ?> />
								Main Gate Portal
							</label>
						</td>
					</tr>
					<tr>
						<th>Translation Mode</th>
						<td>
							<fieldset>
								<label style="display:block;margin-bottom:8px;">
									<input type="radio" name="kh_edu_translator_settings[mode]" value="hybrid" <?php checked( $s['mode'], 'hybrid' ); ?> />
									<strong>Hybrid — Two-Way Auto-Translate + Custom Visual Overrides (Recommended)</strong>
								</label>
								<label style="display:block;margin-bottom:8px;">
									<input type="radio" name="kh_edu_translator_settings[mode]" value="auto" <?php checked( $s['mode'], 'auto' ); ?> />
									<strong>Auto Translate Only (Full Page Two-Way)</strong>
								</label>
								<label style="display:block;">
									<input type="radio" name="kh_edu_translator_settings[mode]" value="custom" <?php checked( $s['mode'], 'custom' ); ?> />
									<strong>Custom Translations Only (Manual)</strong>
								</label>
							</fieldset>
						</td>
					</tr>
					<tr>
						<th>Auto-Translation Caches</th>
						<td>
							<span><strong><?php echo (int) $ja_cache_count; ?></strong> EN&rarr;JP blocks &amp; <strong><?php echo (int) $en_cache_count; ?></strong> JP&rarr;EN blocks cached for instant loading.</span>
							<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=kh_clear_ja_cache' ), 'kh_clear_ja_cache' ) ); ?>" class="button" style="margin-left:10px;">Clear Both Caches</a>
						</td>
					</tr>
				</table>
			</div>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;margin-bottom:18px;">
				<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
					<div>
						<h2 style="margin:0;font-size:16px;">Saved Custom EN &harr; JP Phrase Dictionary</h2>
						<p class="description" style="margin:2px 0 0;">Used for EN&rarr;JP and matching JP&rarr;EN translations. Live edits in <strong>日本語</strong> mode also appear here.</p>
					</div>
					<button type="button" class="button button-secondary" id="kh-add-phrase">+ Add Row</button>
				</div>
				<table class="widefat striped">
					<thead>
						<tr>
							<th style="width:46%;">English Text</th>
							<th style="width:48%;">Custom Japanese (日本語)</th>
							<th style="width:6%;"></th>
						</tr>
					</thead>
					<tbody id="kh-phrase-tbody"></tbody>
				</table>
				<input type="hidden" name="kh_edu_translator_settings[phrases_json]" id="kh-phrases-json" value="<?php echo esc_attr( wp_json_encode( $s['phrases'] ) ); ?>" />
			</div>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;margin-bottom:18px;">
				<h2 style="margin:0 0 6px;font-size:16px;">Saved Visual English &amp; Japanese-Source Text Overrides</h2>
				<p class="description" style="margin:0 0 12px;">Edits saved in <strong>EN</strong> mode (custom English text or JP&rarr;EN overrides) and custom overrides for Japanese-authored text.</p>
				<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
					<div>
						<h3 style="margin:0 0 8px;font-size:13px;">English Overrides (<code>en_overrides</code>)</h3>
						<table class="widefat striped">
							<thead><tr><th>Source Key</th><th>Custom EN</th><th style="width:42px;"></th></tr></thead>
							<tbody id="kh-en-ov-tbody"></tbody>
						</table>
						<input type="hidden" name="kh_edu_translator_settings[en_overrides_json]" id="kh-en-ov-json" value="<?php echo esc_attr( wp_json_encode( (object) $s['en_overrides'] ) ); ?>" />
					</div>
					<div>
						<h3 style="margin:0 0 8px;font-size:13px;">Japanese-Source Overrides (<code>ja_overrides</code>)</h3>
						<table class="widefat striped">
							<thead><tr><th>JP Source Key</th><th>Custom JP</th><th style="width:42px;"></th></tr></thead>
							<tbody id="kh-ja-ov-tbody"></tbody>
						</table>
						<input type="hidden" name="kh_edu_translator_settings[ja_overrides_json]" id="kh-ja-ov-json" value="<?php echo esc_attr( wp_json_encode( (object) $s['ja_overrides'] ) ); ?>" />
					</div>
				</div>
			</div>

			<?php submit_button( 'Save Translator Settings' ); ?>
		</form>

		<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:18px 22px;max-width:980px;margin-top:18px;">
			<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
				<div>
					<h2 style="margin:0;font-size:16px;">Saved Global Visual Image &amp; Background Overrides (<code>kh_edu_visual_media_v1</code>)</h2>
					<p class="description" style="margin:2px 0 0;">Applies globally across both <strong>EN</strong> and <strong>日本語</strong> for all visitors.</p>
				</div>
				<?php if ( ! empty( $img_overrides ) || ! empty( $bg_overrides ) ) : ?>
					<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=kh_reset_visual_media' ), 'kh_reset_visual_media' ) ); ?>" class="button" onclick="return confirm('Reset ALL saved image and background overrides?');">Reset All Media Overrides</a>
				<?php endif; ?>
			</div>
			<?php if ( empty( $img_overrides ) && empty( $bg_overrides ) ) : ?>
				<p class="description">No visual image or background overrides saved yet.</p>
			<?php else : ?>
				<table class="widefat striped">
					<thead>
						<tr>
							<th style="width:110px;">Type</th>
							<th>Target Key</th>
							<th>Replacement URL</th>
							<th style="width:90px;">Action</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $img_overrides as $k => $row ) : ?>
							<tr>
								<td><strong>Image</strong></td>
								<td style="word-break:break-all;"><code><?php echo esc_html( $k ); ?></code></td>
								<td style="word-break:break-all;">
									<?php if ( ! empty( $row['url'] ) ) : ?>
										<a href="<?php echo esc_url( $row['url'] ); ?>" target="_blank"><?php echo esc_html( $row['url'] ); ?></a>
									<?php endif; ?>
								</td>
								<td>
									<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'kh_reset_visual_media', 'kind' => 'image', 'media_key' => $k ), admin_url( 'admin-post.php' ) ), 'kh_reset_visual_media' ) ); ?>" class="button button-small">Reset</a>
								</td>
							</tr>
						<?php endforeach; ?>
						<?php foreach ( $bg_overrides as $k => $row ) : ?>
							<tr>
								<td><strong>Background</strong></td>
								<td style="word-break:break-all;"><code><?php echo esc_html( $k ); ?></code></td>
								<td style="word-break:break-all;">
									<?php if ( ! empty( $row['url'] ) ) : ?>
										<a href="<?php echo esc_url( $row['url'] ); ?>" target="_blank"><?php echo esc_html( $row['url'] ); ?></a>
									<?php endif; ?>
								</td>
								<td>
									<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'kh_reset_visual_media', 'kind' => 'background', 'media_key' => $k ), admin_url( 'admin-post.php' ) ), 'kh_reset_visual_media' ) ); ?>" class="button button-small">Reset</a>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	</div>
	<script>
	(function(){
		var tbody = document.getElementById('kh-phrase-tbody');
		var jsonInput = document.getElementById('kh-phrases-json');
		var phrases = [];
		try { phrases = JSON.parse(jsonInput.value || '[]'); } catch(e) { phrases = []; }

		function esc(v){ return (v||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
		function sync(){ jsonInput.value = JSON.stringify(phrases); }
		function render(){
			tbody.innerHTML = '';
			phrases.forEach(function(row, i){
				var tr = document.createElement('tr');
				tr.innerHTML =
					'<td><textarea rows="2" style="width:100%;" data-k="en" data-i="'+i+'">'+esc(row.en)+'</textarea></td>' +
					'<td><textarea rows="2" style="width:100%;" data-k="ja" data-i="'+i+'">'+esc(row.ja)+'</textarea></td>' +
					'<td><button type="button" class="button-link-delete kh-del-phrase" data-i="'+i+'">&times;</button></td>';
				tbody.appendChild(tr);
			});
			sync();
		}

		tbody.addEventListener('input', function(e){
			var el = e.target;
			if (el.dataset && el.dataset.k) {
				phrases[parseInt(el.dataset.i, 10)][el.dataset.k] = el.value;
				sync();
			}
		});
		tbody.addEventListener('click', function(e){
			if (e.target.classList.contains('kh-del-phrase')) {
				phrases.splice(parseInt(e.target.dataset.i, 10), 1);
				render();
			}
		});
		document.getElementById('kh-add-phrase').addEventListener('click', function(){
			phrases.push({ en: '', ja: '' });
			render();
		});
		render();

		function bindOverrideTable(tbodyId, inputId) {
			var tb = document.getElementById(tbodyId);
			var inp = document.getElementById(inputId);
			var map = {};
			try { map = JSON.parse(inp.value || '{}') || {}; } catch(e) { map = {}; }
			function syncMap(){ inp.value = JSON.stringify(map); }
			function renderMap(){
				tb.innerHTML = '';
				var keys = Object.keys(map);
				if (!keys.length) {
					tb.innerHTML = '<tr><td colspan="3" style="color:#64748b;">None saved yet.</td></tr>';
					syncMap();
					return;
				}
				keys.forEach(function(k){
					var tr = document.createElement('tr');
					var tdK = document.createElement('td');
					tdK.style.wordBreak = 'break-word';
					tdK.textContent = k;
					var tdV = document.createElement('td');
					var ta = document.createElement('textarea');
					ta.rows = 2;
					ta.style.width = '100%';
					ta.value = map[k] || '';
					ta.addEventListener('input', function(){ map[k] = ta.value; syncMap(); });
					tdV.appendChild(ta);
					var tdD = document.createElement('td');
					var btn = document.createElement('button');
					btn.type = 'button';
					btn.className = 'button-link-delete';
					btn.innerHTML = '&times;';
					btn.addEventListener('click', function(){ delete map[k]; renderMap(); });
					tdD.appendChild(btn);
					tr.appendChild(tdK);
					tr.appendChild(tdV);
					tr.appendChild(tdD);
					tb.appendChild(tr);
				});
				syncMap();
			}
			renderMap();
		}
		bindOverrideTable('kh-en-ov-tbody', 'kh-en-ov-json');
		bindOverrideTable('kh-ja-ov-tbody', 'kh-ja-ov-json');
	})();
	</script>
	<?php
}

/* ============================================================================
 * 5. FRONT-END SWITCHER (EN | 日本語) + TWO-WAY AUTO ENGINE + VISUAL EDITOR
 * ============================================================================ */

function kh_render_edu_lang_switcher() {
	if ( ! kh_is_translator_active_for_current_site() ) {
		return;
	}
	$is_travel  = ( function_exists( 'kh_is_travel_template' ) && kh_is_travel_template() );
	$thumb_grad = $is_travel
		? 'linear-gradient(135deg, #1a2d4f 0%, #2a6db5 65%, #3B939B 100%)'
		: 'linear-gradient(135deg, #1D3557 0%, #3B939B 40%, #E84122 78%, #F07F13 100%)';
	?>
	<style>
		.kh-lang-switcher {
			position: relative !important;
			user-select: none !important;
			-webkit-user-select: none !important;
			touch-action: none !important;
			cursor: grab;
		}
		.kh-lang-switcher.is-dragging {
			cursor: grabbing !important;
		}
		.kh-lang-thumb {
			position: absolute;
			top: 4px;
			left: 4px;
			bottom: 4px;
			border-radius: 9999px;
			background: <?php echo esc_attr( $thumb_grad ); ?>;
			box-shadow: 0 3px 10px rgba(29, 53, 87, 0.28);
			transition: transform 0.34s cubic-bezier(0.34, 1.45, 0.64, 1), width 0.28s ease;
			pointer-events: none;
			z-index: 0;
		}
		.kh-lang-switcher.is-dragging .kh-lang-thumb,
		.kh-lang-switcher.is-animating .kh-lang-thumb {
			transition: none !important;
		}
		.kh-lang-btn {
			position: relative;
			z-index: 1;
			color: #1D3557 !important;
			background: transparent !important;
			display: inline-flex !important;
			align-items: center !important;
			gap: 5px !important;
			transition: color 0.22s ease !important;
		}
		.kh-lang-btn:hover:not(.kh-lang-active) {
			color: #E84122 !important;
		}
		.kh-lang-btn.kh-lang-active {
			color: #ffffff !important;
		}
		.kh-lang-switcher.is-half .kh-lang-btn {
			color: #1D3557 !important;
			text-shadow: 0 0 8px rgba(255, 255, 255, 0.9);
		}
		.kh-flag-icon {
			width: 15px;
			height: 15px;
			border-radius: 9999px;
			overflow: hidden;
			flex-shrink: 0;
			box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.14);
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
	</style>
	<div class="kh-lang-switcher notranslate inline-flex items-center gap-1 bg-white border border-slate-200/90 rounded-full p-1 shadow-sm text-xs font-bold shrink-0" role="group" aria-label="Language Switcher">
		<span class="kh-lang-thumb" aria-hidden="true"></span>
		<button type="button" data-kh-lang="en" class="kh-lang-btn kh-lang-active px-2.5 py-1.5 rounded-full cursor-pointer">
			<span class="kh-flag-icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="15" height="15"><rect width="24" height="24" fill="#012169"/><path d="M0 0L24 24M24 0L0 24" stroke="#fff" stroke-width="4.5"/><path d="M0 0L24 24M24 0L0 24" stroke="#C8102E" stroke-width="2.2"/><path d="M12 0V24M0 12H24" stroke="#fff" stroke-width="6.5"/><path d="M12 0V24M0 12H24" stroke="#C8102E" stroke-width="3.6"/></svg>
			</span>
			<span>EN</span>
		</button>
		<button type="button" data-kh-lang="ja" class="kh-lang-btn px-2.5 py-1.5 rounded-full cursor-pointer">
			<span class="kh-flag-icon kh-ja-dot" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="15" height="15"><rect width="24" height="24" fill="#ffffff"/><circle cx="12" cy="12" r="5.8" fill="#BC002D"/></svg>
			</span>
			<span class="kh-ja-label">日本語</span>
		</button>
	</div>
	<?php
}

function kh_output_edu_translator_scripts() {
	if ( ! kh_is_translator_active_for_current_site() ) {
		return;
	}
	$s = kh_get_edu_translator_settings();

	$can_edit       = current_user_can( 'edit_pages' );
	$is_maingate    = ( function_exists( 'kh_is_maingate_template' ) && kh_is_maingate_template() ) || is_front_page();
	$dict           = ( 'auto' === $s['mode'] ) ? array() : $s['phrases'];
	$en_overrides   = ( 'auto' === $s['mode'] ) ? array() : $s['en_overrides'];
	$ja_overrides   = ( 'auto' === $s['mode'] ) ? array() : $s['ja_overrides'];
	$auto_enabled   = in_array( $s['mode'], array( 'hybrid', 'auto' ), true );
	$media_data     = kh_get_edu_visual_media();
	?>
	<?php if ( $can_edit ) : ?>
		<!-- Visual Edit Floating Bar & Modal (Visible to Logged-in Editors in Both EN and 日本語) -->
		<style>
			body.admin-bar { --kh-admin-h: 32px; }
			@media (max-width: 782px) { body.admin-bar { --kh-admin-h: 46px; } }
			#khVisualTrBar {
				position: fixed;
				left: 16px;
				bottom: 124px;
				z-index: 9999;
				max-width: calc(100vw - 32px);
			}
			@media (min-width: 640px) {
				#khVisualTrBar {
					left: 22px;
					bottom: 132px;
				}
			}
			#khVisualTrBar.kh-vtr-maingate {
				z-index: 10002;
				transition: opacity 0.18s ease, transform 0.18s ease;
			}
			#khVisualTrBar.kh-vtr-maingate.is-kb-obscured {
				opacity: 0;
				pointer-events: none;
				transform: translateY(8px);
			}
			#khVisualTrModal.kh-vtr-maingate-modal,
			#khVisualMapModal {
				z-index: 10020 !important;
			}
			#khVisualTrBar.hidden {
				display: none !important;
			}
			.kh-tr-edit-mode .kh-tr-editable:hover {
				outline: 2px dashed #EC4724 !important;
				outline-offset: 2px !important;
				cursor: pointer !important;
				background: rgba(236, 71, 36, 0.08) !important;
			}
			.kh-tr-edit-mode img.kh-tr-editable-img {
				outline: 2px dashed #3B939B !important;
				outline-offset: 2px !important;
				cursor: pointer !important;
			}
			.kh-tr-edit-mode a.kh-tr-editable-link:hover {
				outline: 2px dashed #0284c7 !important;
				outline-offset: 2px !important;
				cursor: pointer !important;
			}
			.kh-tr-edit-mode img.kh-tr-editable-img:hover {
				outline: 3px solid #E84122 !important;
				filter: brightness(0.94);
			}
			.kh-bg-edit-pill {
				position: absolute;
				right: 16px;
				z-index: 50;
				display: inline-flex;
				align-items: center;
				gap: 6px;
				padding: 7px 14px;
				border-radius: 9999px;
				background: rgba(15, 23, 42, 0.92);
				color: #ffffff;
				border: 1.5px solid rgba(255, 255, 255, 0.28);
				box-shadow: 0 8px 22px rgba(15, 23, 42, 0.35);
				font-size: 12px;
				font-weight: 700;
				line-height: 1.2;
				cursor: pointer;
				transition: background 0.15s ease, transform 0.15s ease;
			}
			.kh-bg-edit-pill:hover {
				background: #E84122;
				transform: translateY(-1px);
			}
			.media-modal {
				z-index: 160000 !important;
			}
			.media-modal-backdrop {
				z-index: 159900 !important;
			}
		</style>

		<div id="khVisualTrBar" class="notranslate<?php echo $is_maingate ? ' kh-vtr-maingate' : ''; ?> flex items-center gap-2 bg-slate-900 text-white px-4 py-2.5 rounded-full shadow-2xl border border-white/15 text-xs font-bold">
			<button type="button" id="khVisualTrToggle" class="flex items-center gap-2 cursor-pointer">
				<span>&#9998; Visual Edit:</span>
				<span id="khVisualTrState" class="px-2 py-0.5 rounded-full bg-slate-700 text-slate-200">OFF</span>
			</button>
		</div>

		<div id="khVisualTrModal" class="notranslate<?php echo $is_maingate ? ' kh-vtr-maingate-modal' : ''; ?> hidden fixed inset-0 z-[10000] bg-black/50 flex items-center justify-center p-4">
			<div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6 text-slate-800">
				<div class="flex items-center justify-between mb-4">
					<h3 id="khVisualTrTitle" class="text-lg font-extrabold text-slate-900">Edit Custom Translation</h3>
					<button type="button" id="khVisualTrClose" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
				</div>
				<div class="space-y-4">
					<div id="khVisualTrOrigWrap">
						<label id="khVisualTrOrigLabel" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Original Source Text</label>
						<div id="khVisualTrEn" class="p-3 rounded-xl bg-slate-100 text-sm text-slate-700 max-h-28 overflow-y-auto"></div>
					</div>
					<div id="khVisualTrTextWrap">
						<label id="khVisualTrTargetLabel" for="khVisualTrJa" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Custom Text</label>
						<textarea id="khVisualTrJa" rows="3" class="w-full p-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-[#EC4724]"></textarea>
					</div>
					<div id="khVisualTrLinkWrap" class="hidden">
						<label for="khVisualTrLink" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Button / Social Link URL (href)</label>
						<input type="text" id="khVisualTrLink" class="w-full p-3 rounded-xl border border-slate-300 text-xs font-mono focus:outline-none focus:border-[#EC4724]" placeholder="https://..., tel:+977..., mailto:..., or /page/" />
					</div>
					<div class="flex items-center justify-between pt-2">
						<span id="khVisualTrMsg" class="text-xs font-semibold text-emerald-600"></span>
						<div class="flex gap-2">
							<button type="button" id="khVisualTrReset" class="px-3 py-2 rounded-lg border border-rose-200 text-xs font-bold text-rose-600 hover:bg-rose-50">Reset</button>
							<button type="button" id="khVisualTrCancel" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">Cancel</button>
							<button type="button" id="khVisualTrSave" class="px-5 py-2 rounded-lg bg-[#EC4724] hover:bg-[#d96910] text-white text-xs font-bold shadow">Save</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<script>
	(function(){
		var KH_DICT = <?php echo wp_json_encode( $dict ); ?>;
		var KH_EN_OVERRIDES = <?php echo wp_json_encode( (object) $en_overrides ); ?>;
		var KH_JA_OVERRIDES = <?php echo wp_json_encode( (object) $ja_overrides ); ?>;
		var KH_MEDIA_OVERRIDES = <?php echo wp_json_encode( $media_data ); ?>;
		var KH_AUTO = <?php echo $auto_enabled ? 'true' : 'false'; ?>;
		var CAN_EDIT = <?php echo $can_edit ? 'true' : 'false'; ?>;
		var IS_MAINGATE = <?php echo $is_maingate ? 'true' : 'false'; ?>;
		var IS_CPT_SINGLE = <?php echo is_singular( array( 'destination', 'employee', 'travel_staff' ) ) ? 'true' : 'false'; ?>;
		var AJAX_URL = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
		var TR_NONCE = <?php echo wp_json_encode( wp_create_nonce( 'kh_edu_tr_nonce' ) ); ?>;
		var SAVE_NONCE = <?php echo wp_json_encode( $can_edit ? wp_create_nonce( 'kh_edu_inline_ja_nonce' ) : '' ); ?>;
		var STORAGE_KEY = 'kh_edu_lang_v3';
		var CACHE_KEY_JA = 'kh_ja_cache_v1';
		var CACHE_KEY_EN = 'kh_en_cache_v1';

		var origNodeMap = new WeakMap();
		var origLangMap = new WeakMap();
		var origPlaceholderMap = new WeakMap();
		var origPlaceholderLangMap = new WeakMap();
		var parentDirectNodes = new WeakMap();
		var trackedNodes = [];
		var trackedPlaceholders = [];

		function loadCache(key) {
			var out = {};
			try {
				var raw = localStorage.getItem(key);
				if (raw) {
					var parsed = JSON.parse(raw);
					if (parsed && typeof parsed === 'object') out = parsed;
				}
			} catch (e) {}
			return out;
		}
		function persistLocalCache(key, cacheObj) {
			try {
				var keys = Object.keys(cacheObj);
				if (keys.length > 2500) {
					var trimmed = {};
					keys.slice(keys.length - 2500).forEach(function(k){ trimmed[k] = cacheObj[k]; });
					cacheObj = trimmed;
				}
				localStorage.setItem(key, JSON.stringify(cacheObj));
			} catch (e) {}
			return cacheObj;
		}

		var localJaCache = loadCache(CACHE_KEY_JA);
		var localEnCache = loadCache(CACHE_KEY_EN);

		var manualEnToJa = {};
		var manualJaToEn = {};
		var enOverrideMap = {};
		var jaOverrideMap = {};

		function normText(s) {
			return String(s || '').trim().replace(/\s+/g, ' ');
		}
		function hasJapanese(s) {
			return /[\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FFF]/.test(s);
		}
		function hasLatin(s) {
			return /[A-Za-z]/.test(s);
		}
		function detectOrigLang(s) {
			var jaMatches = s.match(/[\u3040-\u309F\u30A0-\u30FF\u4E00-\u9FFF]/g);
			var latinMatches = s.match(/[A-Za-z]/g);
			var jaCount = jaMatches ? jaMatches.length : 0;
			var latinCount = latinMatches ? latinMatches.length : 0;
			if (jaCount > 0 && jaCount >= latinCount) return 'ja';
			if (latinCount > 0) return 'en';
			return 'en';
		}

		function rebuildManualMaps() {
			manualEnToJa = {};
			manualJaToEn = {};
			enOverrideMap = {};
			jaOverrideMap = {};

			if (Array.isArray(KH_DICT)) {
				KH_DICT.forEach(function(row){
					if (!row) return;
					var en = normText(row.en);
					var ja = normText(row.ja);
					if (en && ja) {
						manualEnToJa[en.toLowerCase()] = ja;
						manualJaToEn[ja] = en;
						manualJaToEn[ja.toLowerCase()] = en;
					}
				});
			}
			if (KH_EN_OVERRIDES && typeof KH_EN_OVERRIDES === 'object') {
				Object.keys(KH_EN_OVERRIDES).forEach(function(k){
					var nk = normText(k);
					var v = String(KH_EN_OVERRIDES[k] || '').trim();
					if (nk && v) {
						enOverrideMap[nk] = v;
						enOverrideMap[nk.toLowerCase()] = v;
					}
				});
			}
			if (KH_JA_OVERRIDES && typeof KH_JA_OVERRIDES === 'object') {
				Object.keys(KH_JA_OVERRIDES).forEach(function(k){
					var nk = normText(k);
					var v = String(KH_JA_OVERRIDES[k] || '').trim();
					if (nk && v) {
						jaOverrideMap[nk] = v;
						jaOverrideMap[nk.toLowerCase()] = v;
					}
				});
			}
		}
		rebuildManualMaps();

		var currentLang = 'en';
		var visualEditOn = false;
		var activeEditItem = null;
		var currentRatio = 0;
		var preloadPromise = null;
		var animRaf = null;

		function positionAllThumbs(ratio) {
			currentRatio = Math.max(0, Math.min(1, ratio));
			var isHalf = currentRatio > 0.12 && currentRatio < 0.88;
			document.querySelectorAll('.kh-lang-switcher').forEach(function(sw){
				var thumb = sw.querySelector('.kh-lang-thumb');
				var btnEn = sw.querySelector('[data-kh-lang="en"]');
				var btnJa = sw.querySelector('[data-kh-lang="ja"]');
				if (!thumb || !btnEn || !btnJa) return;
				var cs = window.getComputedStyle(sw);
				var padL = parseFloat(cs.paddingLeft) || 4;
				var padR = parseFloat(cs.paddingRight) || 4;
				var wEn = btnEn.offsetWidth || 56;
				var wJa = btnJa.offsetWidth || 72;
				var w = wEn + (wJa - wEn) * currentRatio;
				var swW = sw.clientWidth || (wEn + wJa + padL + padR + 4);
				var maxX = Math.max(0, (swW - padL - padR) - w);
				var x = maxX * currentRatio;
				thumb.style.left = padL + 'px';
				thumb.style.width = w + 'px';
				thumb.style.transform = 'translateX(' + x + 'px)';
				sw.classList.toggle('is-half', isHalf);
				btnEn.classList.toggle('kh-lang-active', !isHalf && currentRatio < 0.5);
				btnJa.classList.toggle('kh-lang-active', !isHalf && currentRatio >= 0.5);
			});
		}

		function animateToRatio(targetRatio, durationMs) {
			if (animRaf) cancelAnimationFrame(animRaf);
			var startRatio = currentRatio;
			var startTime = performance.now();
			var dur = durationMs || 380;
			document.querySelectorAll('.kh-lang-switcher').forEach(function(sw){ sw.classList.add('is-animating'); });
			function step(now) {
				var t = Math.min(1, (now - startTime) / dur);
				var ease = 1 - Math.pow(1 - t, 3);
				var r = startRatio + (targetRatio - startRatio) * ease;
				positionAllThumbs(r);
				applyTranslationProgress(r);
				if (t < 1) {
					animRaf = requestAnimationFrame(step);
				} else {
					animRaf = null;
					document.querySelectorAll('.kh-lang-switcher').forEach(function(sw){ sw.classList.remove('is-animating'); });
					positionAllThumbs(targetRatio);
					applyTranslationProgress(targetRatio);
				}
			}
			animRaf = requestAnimationFrame(step);
		}

		function setActiveButtons(lang, loading) {
			document.querySelectorAll('.kh-lang-btn').forEach(function(btn){
				if (btn.getAttribute('data-kh-lang') === 'ja') {
					btn.classList.toggle('kh-ja-loading', !!loading);
					var dot = btn.querySelector('.kh-ja-dot');
					if (dot) dot.classList.toggle('animate-pulse', !!loading);
					var lbl = btn.querySelector('.kh-ja-label');
					if (lbl) lbl.textContent = '日本語';
					else btn.textContent = '日本語';
				}
			});
			// #khVisualTrBar stays visible in BOTH EN and 日本語 for logged-in editors.
		}

		function collectTextNodes() {
			var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
			var nodes = [];
			while (walker.nextNode()) {
				var n = walker.currentNode;
				var p = n.parentElement;
				if (!p) continue;
				if (p.closest('.kh-lang-switcher, .notranslate, #wpadminbar, #khVisualTrBar, #khVisualTrModal, #khakebot-root, script, style, noscript, textarea, input, select, code, pre, svg')) continue;
				var raw = origNodeMap.has(n) ? origNodeMap.get(n) : (n.nodeValue || '');
				var norm = normText(raw);
				var hasDigit = /\d/.test(norm);
				if (!norm || (norm.length < 2 && !hasDigit)) continue;
				var isNumericOnly = !hasLatin(norm) && !hasJapanese(norm);
				if (isNumericOnly && !hasDigit) continue;
				if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(norm) || /^https?:\/\//i.test(norm)) continue;
				var origLang = origLangMap.has(n) ? origLangMap.get(n) : detectOrigLang(norm);
				nodes.push({ node: n, parent: p, raw: raw, norm: norm, origLang: origLang, isNumericOnly: isNumericOnly });
			}
			return nodes;
		}

		function collectPlaceholders() {
			var list = [];
			document.querySelectorAll('input[placeholder], textarea[placeholder], input[type="submit"][value]').forEach(function(el){
				if (el.closest('.kh-lang-switcher, .notranslate, #wpadminbar, #khVisualTrBar, #khVisualTrModal, #khakebot-root')) return;
				var isSub = el.tagName === 'INPUT' && (el.type || '').toLowerCase() === 'submit';
				var raw = origPlaceholderMap.has(el) ? origPlaceholderMap.get(el) : (isSub ? (el.value || '') : (el.getAttribute('placeholder') || ''));
				var norm = normText(raw);
				if (!norm || norm.length < 2) return;
				if (!hasLatin(norm) && !hasJapanese(norm)) return;
				var origLang = origPlaceholderLangMap.has(el) ? origPlaceholderLangMap.get(el) : detectOrigLang(norm);
				list.push({ el: el, raw: raw, norm: norm, origLang: origLang, isSubmit: isSub });
			});
			return list;
		}

		function isCptLocked(el) {
			if (IS_CPT_SINGLE) return true;
			if (!el || !el.closest) return false;
			return !!el.closest('[data-kh-cpt-locked="1"], .kh-cpt-locked, #heroSlider, #khUnivGrid, #khLangGrid, .kh-edu-partner-track, .kh-edu-cities-track, .kh-edu-stories-track, .kh-gallery-grid, .kh-travel-partners-track, .kh-travel-testimonials-track');
		}

		function markEditable(parent, origNorm, origLang, node) {
			if (!CAN_EDIT || !parent || !origNorm) return;
			if (isCptLocked(parent)) return;
			parent.classList.add('kh-tr-editable');
			if (!parent.dataset.khTrOrig) {
				parent.dataset.khTrOrig = origNorm;
				parent.dataset.khTrOrigLang = origLang || 'en';
				parent.dataset.khTrEn = origNorm;
			}
			if (node) {
				var arr = parentDirectNodes.get(parent);
				if (!arr) {
					arr = [];
					parentDirectNodes.set(parent, arr);
				}
				if (arr.indexOf(node) === -1) arr.push(node);
			}
		}

		function replaceNodeText(node, parent, raw, origLang, translated) {
			if (!origNodeMap.has(node)) {
				origNodeMap.set(node, raw);
				origLangMap.set(node, origLang);
				trackedNodes.push(node);
			}
			var lead = raw.match(/^\s*/)[0] || '';
			var trail = raw.match(/\s*$/)[0] || '';
			var cleanTr = String(translated || '').replace(/<\/?g[^>]*>/gi, '').trim();
			var nextVal = lead + cleanTr + trail;
			if (node.nodeValue !== nextVal) {
				node.nodeValue = nextVal;
			}
			if (parent && parent.hasAttribute && parent.hasAttribute('data-target') && cleanTr) {
				parent.setAttribute('data-target', cleanTr);
			}
			markEditable(parent, normText(raw), origLang, node);
		}

		function replacePlaceholderText(el, raw, origLang, translated, isSubmit) {
			if (!origPlaceholderMap.has(el)) {
				origPlaceholderMap.set(el, raw);
				origPlaceholderLangMap.set(el, origLang);
				trackedPlaceholders.push(el);
			}
			var cleanTr = String(translated || '').replace(/<\/?g[^>]*>/gi, '').trim();
			if (isSubmit) {
				if (el.value !== cleanTr) el.value = cleanTr;
			} else if (el.getAttribute('placeholder') !== cleanTr) {
				el.setAttribute('placeholder', cleanTr);
			}
		}

		function getTargetText(origNorm, origLang, targetLang) {
			var key = origNorm.toLowerCase();
			if (targetLang === 'en') {
				if (origLang === 'en') {
					return enOverrideMap[key] || enOverrideMap[origNorm] || origNorm;
				}
				var effJa = jaOverrideMap[origNorm] || jaOverrideMap[key] || origNorm;
				return enOverrideMap[key]
					|| enOverrideMap[origNorm]
					|| manualJaToEn[origNorm]
					|| manualJaToEn[key]
					|| manualJaToEn[effJa]
					|| localEnCache[effJa]
					|| localEnCache[origNorm]
					|| origNorm;
			}

			// targetLang === 'ja'
			if (origLang === 'en') {
				var effEn = enOverrideMap[key] || enOverrideMap[origNorm] || origNorm;
				var effKey = effEn.toLowerCase();
				return manualEnToJa[effKey]
					|| manualEnToJa[key]
					|| localJaCache[effEn]
					|| localJaCache[origNorm]
					|| effEn;
			}
			return jaOverrideMap[origNorm] || jaOverrideMap[key] || origNorm;
		}

		async function fetchBatch(batch, targetLang) {
			var fd = new FormData();
			fd.append('action', 'kh_edu_auto_translate');
			fd.append('nonce', TR_NONCE);
			fd.append('target_lang', targetLang === 'en' ? 'en' : 'ja');
			fd.append('texts', JSON.stringify(batch));
			var res = await fetch(AJAX_URL, { method: 'POST', body: fd, credentials: 'same-origin' });
			var json = await res.json();
			return (json && json.success && json.data && json.data.translations) ? json.data.translations : {};
		}

		function ensureAllTranslations() {
			if (preloadPromise) return preloadPromise;
			preloadPromise = (async function(){
				try {
					var items = collectTextNodes();
					var phItems = collectPlaceholders();
					var pendingEnToJa = {};
					var pendingJaToEn = {};

					items.forEach(function(it){
						if (!origNodeMap.has(it.node)) {
							origNodeMap.set(it.node, it.raw);
							origLangMap.set(it.node, it.origLang);
							trackedNodes.push(it.node);
						}
						markEditable(it.parent, it.norm, it.origLang, it.node);
						if (!KH_AUTO || it.isNumericOnly) return;

						var key = it.norm.toLowerCase();
						if (it.origLang === 'en') {
							var effEn = enOverrideMap[key] || enOverrideMap[it.norm] || it.norm;
							if (!manualEnToJa[effEn.toLowerCase()] && !manualEnToJa[key] && !localJaCache[effEn]) {
								pendingEnToJa[effEn] = true;
							}
						} else {
							var effJa = jaOverrideMap[it.norm] || jaOverrideMap[key] || it.norm;
							if (!enOverrideMap[key] && !enOverrideMap[it.norm] && !manualJaToEn[it.norm] && !manualJaToEn[effJa] && !localEnCache[effJa]) {
								pendingJaToEn[effJa] = true;
							}
						}
					});

					phItems.forEach(function(ph){
						if (!origPlaceholderMap.has(ph.el)) {
							origPlaceholderMap.set(ph.el, ph.raw);
							origPlaceholderLangMap.set(ph.el, ph.origLang);
							trackedPlaceholders.push(ph.el);
						}
						if (!KH_AUTO) return;

						var key = ph.norm.toLowerCase();
						if (ph.origLang === 'en') {
							var effEn = enOverrideMap[key] || enOverrideMap[ph.norm] || ph.norm;
							if (!manualEnToJa[effEn.toLowerCase()] && !manualEnToJa[key] && !localJaCache[effEn]) {
								pendingEnToJa[effEn] = true;
							}
						} else {
							var effJa = jaOverrideMap[ph.norm] || jaOverrideMap[key] || ph.norm;
							if (!enOverrideMap[key] && !enOverrideMap[ph.norm] && !manualJaToEn[ph.norm] && !manualJaToEn[effJa] && !localEnCache[effJa]) {
								pendingJaToEn[effJa] = true;
							}
						}
					});

					if (!KH_AUTO) return;

					var enList = Object.keys(pendingEnToJa);
					for (var i = 0; i < enList.length; i += 25) {
						var trJa = await fetchBatch(enList.slice(i, i + 25), 'ja').catch(function(){ return {}; });
						if (trJa && typeof trJa === 'object') {
							Object.keys(trJa).forEach(function(k){ localJaCache[k] = trJa[k]; });
							localJaCache = persistLocalCache(CACHE_KEY_JA, localJaCache);
							applyTranslationProgress(currentRatio);
						}
					}

					var jaList = Object.keys(pendingJaToEn);
					for (var j = 0; j < jaList.length; j += 25) {
						var trEn = await fetchBatch(jaList.slice(j, j + 25), 'en').catch(function(){ return {}; });
						if (trEn && typeof trEn === 'object') {
							Object.keys(trEn).forEach(function(k){ localEnCache[k] = trEn[k]; });
							localEnCache = persistLocalCache(CACHE_KEY_EN, localEnCache);
							applyTranslationProgress(currentRatio);
						}
					}
				} finally {
					preloadPromise = null;
				}
			})();
			return preloadPromise;
		}

		function applyTranslationProgress(ratio) {
			var r = Math.max(0, Math.min(1, ratio));
			var effectiveRatio = (r <= 0.14) ? 0 : (r >= 0.86 ? 1 : 0.5);
			var items = collectTextNodes();
			var phItems = collectPlaceholders();

			var visItems = [];
			var hidItems = [];
			items.forEach(function(it){
				if (it.parent && it.parent.offsetParent !== null) visItems.push(it);
				else hidItems.push(it);
			});

			function applyList(list, isHalf) {
				list.forEach(function(it, idx){
					if (!origNodeMap.has(it.node)) {
						origNodeMap.set(it.node, it.raw);
						origLangMap.set(it.node, it.origLang);
						trackedNodes.push(it.node);
					}
					var targetLang;
					if (isHalf) {
						targetLang = (idx % 2 === 0) ? 'ja' : 'en';
					} else {
						targetLang = (effectiveRatio >= 1) ? 'ja' : 'en';
					}
					var targetText = getTargetText(it.norm, it.origLang, targetLang);
					if (targetText === it.norm && origNodeMap.has(it.node)) {
						var origVal = origNodeMap.get(it.node);
						if (it.node.nodeValue !== origVal) {
							it.node.nodeValue = origVal;
						}
						markEditable(it.parent, it.norm, it.origLang, it.node);
					} else {
						replaceNodeText(it.node, it.parent, it.raw, it.origLang, targetText);
					}
				});
			}

			var isHalfState = (effectiveRatio > 0 && effectiveRatio < 1);
			applyList(visItems, isHalfState);
			applyList(hidItems, isHalfState);

			phItems.forEach(function(ph, idx){
				if (!origPlaceholderMap.has(ph.el)) {
					origPlaceholderMap.set(ph.el, ph.raw);
					origPlaceholderLangMap.set(ph.el, ph.origLang);
					trackedPlaceholders.push(ph.el);
				}
				var targetLang = isHalfState ? ((idx % 2 === 0) ? 'ja' : 'en') : ((effectiveRatio >= 1) ? 'ja' : 'en');
				var targetPh = getTargetText(ph.norm, ph.origLang, targetLang);
				if (targetPh === ph.norm && origPlaceholderMap.has(ph.el)) {
					var origPhVal = origPlaceholderMap.get(ph.el);
					if (ph.isSubmit) {
						if (ph.el.value !== origPhVal) ph.el.value = origPhVal;
					} else if (ph.el.getAttribute('placeholder') !== origPhVal) {
						ph.el.setAttribute('placeholder', origPhVal);
					}
				} else {
					replacePlaceholderText(ph.el, ph.raw, ph.origLang, targetPh, ph.isSubmit);
				}
			});
		}

		async function translateToJapanese() {
			currentLang = 'ja';
			setActiveButtons('ja', true);
			animateToRatio(1, 850);
			await ensureAllTranslations();
			if (currentLang === 'ja') {
				applyTranslationProgress(1);
			}
			setActiveButtons('ja', false);
		}

		async function translateToEnglish() {
			currentLang = 'en';
			setActiveButtons('en', false);
			animateToRatio(0, 750);
			await ensureAllTranslations();
			if (currentLang === 'en') {
				applyTranslationProgress(0);
			}
		}

		function switchLang(lang) {
			localStorage.setItem(STORAGE_KEY, lang);
			if (lang === 'ja') {
				translateToJapanese();
			} else {
				translateToEnglish();
			}
		}

		/* ================================================================
		 * GLOBAL VISUAL MEDIA OVERRIDES (IMAGES & CSS BACKGROUNDS)
		 * ================================================================ */

		function canonicalMediaUrl(src) {
			var s = String(src || '').trim();
			if (!s) return '';
			try {
				var u = new URL(s, window.location.href);
				if (u.origin === window.location.origin) {
					return u.pathname + u.search;
				}
				return u.href;
			} catch (e) {
				return s;
			}
		}

		function stableDomSignature(el) {
			var root = document.querySelector('#main, #primary, main') || document.body;
			if (!root.contains(el)) root = document.body;
			var parts = [];
			var cur = el;
			while (cur && cur !== root && cur.nodeType === 1) {
				var tag = cur.tagName.toLowerCase();
				var id = (cur.id && cur.id.indexOf('khVisual') !== 0 && cur.id.indexOf('khakebot') !== 0) ? cur.id : '';
				if (id) {
					parts.unshift(tag + '#' + id);
					break;
				}
				var siblings = cur.parentElement ? Array.prototype.filter.call(cur.parentElement.children, function(c){
					if (!c || c.tagName !== cur.tagName) return false;
					if (c.id === 'wpadminbar' || c.id === 'khVisualTrBar' || c.id === 'khVisualTrModal' || c.id === 'khakebot-root') return false;
					return true;
				}) : [cur];
				var idx = siblings.indexOf(cur) + 1;
				var cls = Array.prototype.filter.call(cur.classList || [], function(c){
					return c && c.indexOf('kh-') !== 0;
				}).slice(0, 2).join('.');
				parts.unshift(tag + (cls ? '.' + cls : '') + ':nth-of-type(' + idx + ')');
				cur = cur.parentElement;
			}
			return parts.join('>');
		}

		function isExcludedImg(img) {
			if (!img || img.tagName !== 'IMG') return true;
			if (isCptLocked(img)) return true;
			if (img.closest('#khakebot-root, #wpadminbar, #khVisualTrBar, #khVisualTrModal, .kh-lang-switcher, .kh-flag-icon, #khEduLightbox, #khStoryModal, .notranslate')) return true;
			if (!img.dataset.khOrigSrc && !(img.getAttribute('src') || '').trim()) return true;
			return false;
		}

		function initMediaElements() {
			document.querySelectorAll('img').forEach(function(img){
				if (isExcludedImg(img)) return;
				if (!img.dataset.khOrigSrc) {
					var rawSrc = (img.getAttribute('src') || '').trim();
					if (!rawSrc) return;
					img.dataset.khOrigSrc = canonicalMediaUrl(rawSrc);
					img.dataset.khOrigRawSrc = rawSrc;
					img.dataset.khOrigSrcset = img.getAttribute('srcset') || '';
					img.dataset.khOrigSizes = img.getAttribute('sizes') || '';
					img.dataset.khOrigAlt = img.getAttribute('alt') || '';
					if (img.parentElement && img.parentElement.tagName === 'PICTURE') {
						img.parentElement.querySelectorAll('source').forEach(function(srcEl){
							if (!srcEl.dataset.khOrigSrcset) {
								srcEl.dataset.khOrigSrcset = srcEl.getAttribute('srcset') || '';
							}
						});
					}
				}
			});
		}

		function detectBgSections() {
			var found = [];
			var seen = new WeakSet();
			var candidates = document.querySelectorAll('section, .hero-slide-item, [style*="background-image"], div[class*="hero"], div[class*="banner"], main > div, #main > div, #primary > div');
			candidates.forEach(function(el){
				if (!el || seen.has(el)) return;
				if (isCptLocked(el)) return;
				if (el.closest('header, nav, #masthead, #mainNav, #mobileNav, #mobileMenu, #khakebot-root, #wpadminbar, #khVisualTrBar, #khVisualTrModal, .kh-lang-switcher, .notranslate')) return;
				if (/^(HEADER|NAV)$/.test(el.tagName) || /^(masthead|mainNav|mobileNav|mobileMenu)$/.test(el.id || '')) return;
				var rect = el.getBoundingClientRect();
				if (rect.width < 240 || rect.height < 120) return;
				var cs = window.getComputedStyle(el);
				var bgImg = cs ? cs.backgroundImage : 'none';
				if (!bgImg || bgImg === 'none') return;
				var hasUrl = /url\(/i.test(bgImg);
				var isHeroGrad = (el.tagName === 'SECTION' || el.classList.contains('hero-slide-item')) && rect.height >= 120;
				if (!hasUrl && !isHeroGrad && !el.dataset.khBgKey) return;

				if (!el.dataset.khBgKey) {
					el.dataset.khBgKey = window.location.pathname + '::' + stableDomSignature(el);
					el.dataset.khOrigBgImage = el.style.backgroundImage || '';
					el.dataset.khOrigBgSize = el.style.backgroundSize || '';
					el.dataset.khOrigBgPos = el.style.backgroundPosition || '';
				}
				seen.add(el);
				found.push(el);
			});
			return found;
		}

		function applyMediaOverrides() {
			var imgMap = (KH_MEDIA_OVERRIDES && KH_MEDIA_OVERRIDES.images) ? KH_MEDIA_OVERRIDES.images : {};
			var bgMap = (KH_MEDIA_OVERRIDES && KH_MEDIA_OVERRIDES.backgrounds) ? KH_MEDIA_OVERRIDES.backgrounds : {};

			document.querySelectorAll('img').forEach(function(img){
				var origKey = img.dataset.khOrigSrc;
				if (!origKey) return;
				var ov = imgMap[origKey];
				if (ov && ov.url) {
					if (img.getAttribute('src') !== ov.url) {
						img.src = ov.url;
					}
					img.removeAttribute('srcset');
					img.removeAttribute('sizes');
					img.removeAttribute('data-src');
					img.removeAttribute('data-srcset');
					if (ov.alt) img.alt = ov.alt;
					if (img.parentElement && img.parentElement.tagName === 'PICTURE') {
						img.parentElement.querySelectorAll('source').forEach(function(srcEl){
							srcEl.setAttribute('srcset', ov.url);
						});
					}
					img.dataset.khImgApplied = '1';
				} else if (img.dataset.khImgApplied === '1') {
					img.src = img.dataset.khOrigRawSrc || origKey;
					if (img.dataset.khOrigSrcset) img.setAttribute('srcset', img.dataset.khOrigSrcset);
					else img.removeAttribute('srcset');
					if (img.dataset.khOrigSizes) img.setAttribute('sizes', img.dataset.khOrigSizes);
					else img.removeAttribute('sizes');
					img.alt = img.dataset.khOrigAlt || '';
					if (img.parentElement && img.parentElement.tagName === 'PICTURE') {
						img.parentElement.querySelectorAll('source').forEach(function(srcEl){
							if (srcEl.dataset.khOrigSrcset) srcEl.setAttribute('srcset', srcEl.dataset.khOrigSrcset);
						});
					}
					delete img.dataset.khImgApplied;
				}
			});

			var bgSections = detectBgSections();
			bgSections.forEach(function(el){
				var key = el.dataset.khBgKey;
				if (!key) return;
				var ov = bgMap[key];
				if (ov && ov.url) {
					var nextUrl = 'url("' + String(ov.url).replace(/"/g, '\\"') + '")';
					el.style.setProperty('background-image', nextUrl, 'important');
					el.style.setProperty('background-size', 'cover', 'important');
					el.style.setProperty('background-position', 'center center', 'important');
					el.dataset.khBgApplied = '1';
				} else if (el.dataset.khBgApplied === '1') {
					el.style.removeProperty('background-image');
					el.style.removeProperty('background-size');
					el.style.removeProperty('background-position');
					if (el.dataset.khOrigBgImage) el.style.backgroundImage = el.dataset.khOrigBgImage;
					if (el.dataset.khOrigBgSize) el.style.backgroundSize = el.dataset.khOrigBgSize;
					if (el.dataset.khOrigBgPos) el.style.backgroundPosition = el.dataset.khOrigBgPos;
					delete el.dataset.khBgApplied;
				}
			});

			var mapOverrides = (KH_MEDIA_OVERRIDES && KH_MEDIA_OVERRIDES.maps) ? KH_MEDIA_OVERRIDES.maps : {};
			var mapIframes = detectMapIframes();
			mapIframes.forEach(function(iframe){
				var mKey = iframe.dataset.khMapKey;
				if (!mKey) return;
				var ov = mapOverrides[mKey];
				if (ov && ov.url) {
					if (iframe.getAttribute('src') !== ov.url) {
						iframe.src = ov.url;
					}
					iframe.dataset.khMapApplied = '1';
				} else if (iframe.dataset.khMapApplied === '1') {
					iframe.src = iframe.dataset.khOrigMapSrc || '';
					delete iframe.dataset.khMapApplied;
				}
			});

			var linkOverrides = (KH_MEDIA_OVERRIDES && KH_MEDIA_OVERRIDES.links) ? KH_MEDIA_OVERRIDES.links : {};
			detectEditableLinks().forEach(function(a){
				var lKey = a.dataset.khLinkKey;
				if (!lKey) return;
				var ov = linkOverrides[lKey];
				if (ov && ov.url) {
					if (a.getAttribute('href') !== ov.url) {
						a.setAttribute('href', ov.url);
					}
					a.dataset.khLinkApplied = '1';
				} else if (a.dataset.khLinkApplied === '1') {
					a.setAttribute('href', a.dataset.khOrigHref || '#');
					delete a.dataset.khLinkApplied;
				}
			});
		}

		function detectEditableLinks() {
			var found = [];
			document.querySelectorAll('a[href]').forEach(function(a){
				if (isCptLocked(a)) return;
				if (a.closest('#khakebot-root, #wpadminbar, #khVisualTrBar, #khVisualTrModal, #khVisualMapModal, .kh-lang-switcher, .media-modal')) return;
				var rawHref = a.dataset.khOrigHref || (a.getAttribute('href') || '').trim();
				if (!rawHref || rawHref.indexOf('javascript:') === 0) return;
				if (!a.dataset.khOrigHref) {
					a.dataset.khOrigHref = rawHref;
				}
				if (!a.dataset.khLinkKey) {
					a.dataset.khLinkKey = window.location.pathname + '::' + stableDomSignature(a);
				}
				found.push(a);
			});
			return found;
		}

		function detectMapIframes() {
			var found = [];
			document.querySelectorAll('iframe').forEach(function(iframe){
				if (iframe.closest('#khakebot-root, #wpadminbar, #khVisualTrBar, #khVisualTrModal')) return;
				var rawSrc = iframe.dataset.khOrigMapSrc || (iframe.getAttribute('src') || '').trim();
				if (!rawSrc || !/google\.com\/maps|maps\.google\.com/i.test(rawSrc)) return;
				if (!iframe.dataset.khOrigMapSrc) {
					iframe.dataset.khOrigMapSrc = rawSrc;
				}
				if (!iframe.dataset.khMapKey) {
					iframe.dataset.khMapKey = window.location.pathname + '::' + stableDomSignature(iframe);
				}
				found.push(iframe);
			});
			return found;
		}

		function normalizeMapInput(raw) {
			var val = String(raw || '').trim();
			if (!val) return '';
			// 1. Full <iframe> embed code -> extract src="..."
			var iframeMatch = val.match(/src\s*=\s*["']([^"']+)["']/i);
			if (iframeMatch && iframeMatch[1]) {
				val = iframeMatch[1].trim();
			}
			// 2. Direct Google Maps embed URL
			if (/^https:\/\/(www\.google\.com\/maps\/embed|maps\.google\.com\/maps\?.*output=embed)/i.test(val)) {
				return val;
			}
			// 3. Regular Google Maps link with @lat,lng -> convert to embed
			var atMatch = val.match(/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/);
			if (/^https?:\/\/(www\.)?google\.com\/maps/i.test(val) && atMatch) {
				return 'https://maps.google.com/maps?q=' + encodeURIComponent(atMatch[1] + ',' + atMatch[2]) + '&z=16&output=embed';
			}
			// 4. Plain address, place name, or coordinates ("27.7057, 85.3196")
			if (!/^https?:\/\//i.test(val)) {
				return 'https://maps.google.com/maps?q=' + encodeURIComponent(val) + '&z=16&output=embed';
			}
			return val;
		}

		function openMapEditor(key, iframeEl) {
			var existing = document.getElementById('khVisualMapModal');
			if (existing) existing.remove();
			var currentUrl = (KH_MEDIA_OVERRIDES && KH_MEDIA_OVERRIDES.maps && KH_MEDIA_OVERRIDES.maps[key] && KH_MEDIA_OVERRIDES.maps[key].url)
				? KH_MEDIA_OVERRIDES.maps[key].url
				: (iframeEl.getAttribute('src') || '');

			var wrap = document.createElement('div');
			wrap.id = 'khVisualMapModal';
			wrap.className = 'notranslate fixed inset-0 z-[10001] bg-black/55 flex items-center justify-center p-4';
			wrap.innerHTML =
				'<div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-5 border border-slate-200">' +
					'<div class="flex items-center justify-between mb-2">' +
						'<h3 class="text-base font-extrabold text-slate-900">Change Office Map</h3>' +
						'<button type="button" id="khMapCloseX" class="text-slate-400 hover:text-slate-700 text-xl font-bold leading-none">&times;</button>' +
					'</div>' +
					'<p class="text-xs text-slate-600 mb-3">Paste a <strong>Google Maps embed code</strong>, <strong>embed URL</strong>, or simply type an <strong>address / coordinates</strong> (e.g. <code>Bagbazar, Kathmandu</code> or <code>27.7057, 85.3196</code>).</p>' +
					'<textarea id="khMapInput" rows="3" class="w-full p-3 rounded-xl border border-slate-300 text-xs font-mono text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#EC4724]" placeholder="Paste Google Maps iframe, URL, or type address..."></textarea>' +
					'<div id="khMapStatus" class="text-xs text-rose-600 mt-2 min-h-[16px]"></div>' +
					'<div class="flex items-center justify-between mt-4 gap-2">' +
						'<button type="button" id="khMapReset" class="px-3 py-2 rounded-lg border border-rose-200 text-xs font-bold text-rose-600 hover:bg-rose-50">Reset</button>' +
						'<div class="flex items-center gap-2">' +
							'<button type="button" id="khMapCancel" class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50">Cancel</button>' +
							'<button type="button" id="khMapSave" class="px-5 py-2 rounded-lg bg-[#EC4724] hover:bg-[#d96910] text-white text-xs font-bold shadow">Save Map</button>' +
						'</div>' +
					'</div>' +
				'</div>';
			document.body.appendChild(wrap);

			var inp = wrap.querySelector('#khMapInput');
			var st  = wrap.querySelector('#khMapStatus');
			inp.value = currentUrl;
			inp.focus();

			function closeModal() { wrap.remove(); }
			wrap.querySelector('#khMapCloseX').addEventListener('click', closeModal);
			wrap.querySelector('#khMapCancel').addEventListener('click', closeModal);
			wrap.addEventListener('click', function(ev){ if (ev.target === wrap) closeModal(); });

			wrap.querySelector('#khMapReset').addEventListener('click', async function(){
				st.textContent = 'Resetting...';
				var res = await saveVisualMediaOverride('map', key, '', 0, '');
				if (res && res.success) closeModal();
				else st.textContent = (res && res.data && res.data.message) ? res.data.message : 'Reset failed.';
			});

			wrap.querySelector('#khMapSave').addEventListener('click', async function(){
				var nextUrl = normalizeMapInput(inp.value);
				if (!nextUrl) {
					st.textContent = 'Please enter a Google Maps embed code, URL, or address.';
					return;
				}
				st.textContent = 'Saving...';
				var res = await saveVisualMediaOverride('map', key, nextUrl, 0, '');
				if (res && res.success) {
					closeModal();
				} else {
					st.textContent = (res && res.data && res.data.message) ? res.data.message : 'Invalid Google Maps URL.';
				}
			});
		}

		async function saveVisualMediaOverride(kind, key, url, id, alt) {
			var fd = new FormData();
			fd.append('action', 'kh_edu_save_visual_media');
			fd.append('nonce', SAVE_NONCE);
			fd.append('kind', kind);
			fd.append('key', key);
			fd.append('url', url || '');
			fd.append('id', id ? String(id) : '0');
			fd.append('alt', alt || '');
			var res = await fetch(AJAX_URL, { method: 'POST', body: fd, credentials: 'same-origin' });
			var json = await res.json();
			if (json && json.success && json.data && json.data.media) {
				KH_MEDIA_OVERRIDES = json.data.media;
				applyMediaOverrides();
			}
			return json;
		}

		function openMediaPicker(kind, key, targetEl) {
			if (!window.wp || !wp.media) {
				alert('WordPress Media Library is not available on this page.');
				return;
			}
			var existingBucket = (kind === 'image')
				? (KH_MEDIA_OVERRIDES && KH_MEDIA_OVERRIDES.images)
				: (KH_MEDIA_OVERRIDES && KH_MEDIA_OVERRIDES.backgrounds);
			var hasExisting = !!(existingBucket && existingBucket[key] && existingBucket[key].url);

			var frame = wp.media({
				title: (kind === 'image') ? 'Select Replacement Image' : 'Select Background Image',
				button: { text: 'Apply & Save' },
				library: { type: 'image' },
				multiple: false
			});

			frame.on('open', function(){
				if (!hasExisting) return;
				setTimeout(function(){
					try {
						var modalEl = frame.el || document.querySelector('.media-modal');
						var secBar = modalEl ? modalEl.querySelector('.media-toolbar-secondary') : null;
						if (secBar && !secBar.querySelector('.kh-media-reset-btn')) {
							var rst = document.createElement('button');
							rst.type = 'button';
							rst.className = 'button media-button button-large kh-media-reset-btn';
							rst.style.cssText = 'color:#b91c1c;border-color:#fca5a5;margin-top:10px;';
							rst.textContent = 'Reset to Original';
							rst.addEventListener('click', async function(){
								rst.disabled = true;
								await saveVisualMediaOverride(kind, key, '', 0, '');
								frame.close();
							});
							secBar.appendChild(rst);
						}
					} catch (e) {}
				}, 50);
			});

			frame.on('select', async function(){
				var att = frame.state().get('selection').first();
				if (!att) return;
				var data = att.toJSON();
				if (!data || !data.url) return;
				await saveVisualMediaOverride(kind, key, data.url, data.id || 0, data.alt || '');
			});

			frame.open();
		}

		function refreshVisualMediaOverlays() {
			document.querySelectorAll('.kh-bg-edit-pill').forEach(function(pill){ pill.remove(); });
			document.querySelectorAll('[data-kh-bg-was-static="1"]').forEach(function(el){
				el.style.position = '';
				delete el.dataset.khBgWasStatic;
			});
			document.querySelectorAll('img.kh-tr-editable-img').forEach(function(img){
				img.classList.remove('kh-tr-editable-img');
			});
			document.querySelectorAll('a.kh-tr-editable-link').forEach(function(a){
				a.classList.remove('kh-tr-editable-link');
			});

			if (!CAN_EDIT || !visualEditOn) return;

			initMediaElements();
			document.querySelectorAll('img').forEach(function(img){
				if (!isExcludedImg(img) && img.dataset.khOrigSrc) {
					img.classList.add('kh-tr-editable-img');
				}
			});
			detectEditableLinks().forEach(function(a){
				a.classList.add('kh-tr-editable-link');
			});

			var bgSections = detectBgSections();
			var adminBarEl = document.getElementById('wpadminbar');
			var adminH = adminBarEl ? adminBarEl.getBoundingClientRect().height : 0;
			var mgNavEl = IS_MAINGATE ? document.querySelector('.kh-mg-nav') : null;
			var mgNavH = mgNavEl ? mgNavEl.getBoundingClientRect().height : 0;
			bgSections.forEach(function(el){
				var cs = window.getComputedStyle(el);
				if (cs && cs.position === 'static') {
					el.dataset.khBgWasStatic = '1';
					el.style.position = 'relative';
				}
				var rect = el.getBoundingClientRect();
				var pill = document.createElement('button');
				pill.type = 'button';
				pill.className = 'kh-bg-edit-pill notranslate';
				pill.innerHTML = '<span>&#128444;</span><span>Change Background</span>';
				if (IS_MAINGATE) {
					var safeTop = (rect.top < 115) ? Math.max(12, Math.ceil(adminH + mgNavH - rect.top + 12)) : 12;
					pill.style.top = Math.min(safeTop, Math.max(12, el.offsetHeight - 44)) + 'px';
				} else {
					pill.style.top = (rect.top < 80) ? '86px' : '16px';
				}
				pill.addEventListener('click', function(e){
					e.preventDefault();
					e.stopPropagation();
					openMediaPicker('background', el.dataset.khBgKey, el);
				});
				el.appendChild(pill);
			});

			var mapIframes = detectMapIframes();
			mapIframes.forEach(function(iframe){
				var host = iframe.parentElement;
				if (!host) return;
				var hcs = window.getComputedStyle(host);
				if (hcs && hcs.position === 'static') {
					host.dataset.khBgWasStatic = '1';
					host.style.position = 'relative';
				}
				var pill = document.createElement('button');
				pill.type = 'button';
				pill.className = 'kh-bg-edit-pill notranslate';
				pill.innerHTML = '<span>&#128506;</span><span>Change Map</span>';
				pill.style.top = '16px';
				pill.style.right = '16px';
				pill.addEventListener('click', function(e){
					e.preventDefault();
					e.stopPropagation();
					openMapEditor(iframe.dataset.khMapKey, iframe);
				});
				host.appendChild(pill);
			});
		}

		function getDirectTextForElement(target) {
			var direct = parentDirectNodes.get(target);
			if (direct && direct.length) {
				var activeTexts = [];
				direct.forEach(function(n){
					if (n && n.nodeValue && n.nodeValue.trim()) activeTexts.push(n.nodeValue.trim());
				});
				if (activeTexts.length) {
					return {
						node: direct[0],
						origNorm: normText(origNodeMap.get(direct[0]) || target.dataset.khTrOrig || ''),
						origLang: origLangMap.get(direct[0]) || target.dataset.khTrOrigLang || 'en',
						currentText: activeTexts[0]
					};
				}
			}
			// Fallback: check direct child text nodes
			for (var i = 0; i < target.childNodes.length; i++) {
				var c = target.childNodes[i];
				if (c.nodeType === 3 && origNodeMap.has(c)) {
					return {
						node: c,
						origNorm: normText(origNodeMap.get(c)),
						origLang: origLangMap.get(c) || 'en',
						currentText: (c.nodeValue || '').trim()
					};
				}
			}
			var fallbackOrig = target.dataset.khTrOrig || target.dataset.khTrEn || '';
			return {
				node: null,
				origNorm: normText(fallbackOrig),
				origLang: target.dataset.khTrOrigLang || detectOrigLang(fallbackOrig),
				currentText: (target.textContent || '').trim()
			};
		}

		// Visual Click-to-Edit Logic for Logged-In Editors (Text in EN/JP, <img>, CSS Backgrounds)
		function initVisualEditor() {
			if (!CAN_EDIT) return;
			var toggleBtn = document.getElementById('khVisualTrToggle');
			var barEl = document.getElementById('khVisualTrBar');
			var stateEl = document.getElementById('khVisualTrState');

			function syncVisualBarMainGateOverlap() {
				if (!IS_MAINGATE || !barEl) return;
				var kbWin = document.getElementById('khakebot-window');
				var obscured = !!(kbWin && kbWin.classList.contains('kb-open'));
				barEl.classList.toggle('is-kb-obscured', obscured);
			}

			if (IS_MAINGATE && barEl) {
				var kbWinObs = document.getElementById('khakebot-window');
				if (window.MutationObserver && kbWinObs) {
					var mo = new MutationObserver(syncVisualBarMainGateOverlap);
					mo.observe(kbWinObs, { attributes: true, attributeFilter: ['class'] });
				}
				syncVisualBarMainGateOverlap();
			}
			var modal = document.getElementById('khVisualTrModal');
			var titleEl = document.getElementById('khVisualTrTitle');
			var origLabel = document.getElementById('khVisualTrOrigLabel');
			var targetLabel = document.getElementById('khVisualTrTargetLabel');
			var enBox = document.getElementById('khVisualTrEn');
			var jaBox = document.getElementById('khVisualTrJa');
			var origWrap = document.getElementById('khVisualTrOrigWrap');
			var textWrap = document.getElementById('khVisualTrTextWrap');
			var linkWrap = document.getElementById('khVisualTrLinkWrap');
			var linkBox = document.getElementById('khVisualTrLink');
			var msgEl = document.getElementById('khVisualTrMsg');
			var saveBtn = document.getElementById('khVisualTrSave');
			var resetBtn = document.getElementById('khVisualTrReset');

			if (!toggleBtn || !modal) return;

			toggleBtn.addEventListener('click', function(){
				visualEditOn = !visualEditOn;
				document.body.classList.toggle('kh-tr-edit-mode', visualEditOn);
				stateEl.textContent = visualEditOn ? 'ON (Text / Img / Link / Map)' : 'OFF';
				stateEl.className = visualEditOn
					? 'px-2 py-0.5 rounded-full bg-[#EC4724] text-white'
					: 'px-2 py-0.5 rounded-full bg-slate-700 text-slate-200';
				refreshVisualMediaOverlays();
			});

			document.addEventListener('click', function(e){
				if (!visualEditOn) return;
				if (e.target.closest('#khVisualTrBar, #khVisualTrModal, #khVisualMapModal, .kh-lang-switcher, #khakebot-root, #wpadminbar, .kh-bg-edit-pill, .media-modal, .media-modal-backdrop')) return;

				// 1. Check <img> click first (capture phase prevents parent <a> navigation)
				var img = e.target.closest('img.kh-tr-editable-img');
				if (img && !isExcludedImg(img) && img.dataset.khOrigSrc) {
					e.preventDefault();
					e.stopPropagation();
					openMediaPicker('image', img.dataset.khOrigSrc, img);
					return;
				}

				// 2. Check text element and/or parent link (buttons, social icons, nav links)
				var target = e.target.closest('.kh-tr-editable');
				var anchor = e.target.closest('a.kh-tr-editable-link');
				if (!target && !anchor) return;
				e.preventDefault();
				e.stopPropagation();

				var info = target ? getDirectTextForElement(target) : { node: null, origNorm: '', origLang: 'en', currentText: '' };
				var hasText = !!info.origNorm;
				var hasLink = !!(anchor && anchor.dataset.khLinkKey);
				if (!hasText && !hasLink) return;

				var editLang = (currentLang === 'ja') ? 'ja' : 'en';
				activeEditItem = {
					el: target || anchor,
					node: info.node,
					source: info.origNorm,
					origLang: info.origLang,
					editLang: editLang,
					hasText: hasText,
					anchor: hasLink ? anchor : null,
					linkKey: hasLink ? anchor.dataset.khLinkKey : '',
					origHref: hasLink ? (anchor.dataset.khOrigHref || '') : ''
				};

				if (origWrap) origWrap.classList.toggle('hidden', !hasText);
				if (textWrap) textWrap.classList.toggle('hidden', !hasText);
				if (linkWrap) linkWrap.classList.toggle('hidden', !hasLink);

				if (hasText && hasLink) {
					if (titleEl) titleEl.textContent = (editLang === 'en') ? 'Edit Button Text & Link' : 'Edit Japanese Button & Link';
				} else if (hasLink) {
					if (titleEl) titleEl.textContent = 'Edit Button / Social Link URL';
				} else {
					if (titleEl) titleEl.textContent = (editLang === 'en') ? 'Edit English Text Override' : 'Edit Custom Japanese Translation';
				}

				if (origLabel) origLabel.textContent = (info.origLang === 'ja') ? 'Original Japanese Source' : 'Original English Source';
				if (targetLabel) targetLabel.textContent = (editLang === 'en') ? 'Custom English (EN)' : 'Custom Japanese (日本語)';

				enBox.textContent = info.origNorm;
				jaBox.value = info.currentText;
				if (linkBox) linkBox.value = hasLink ? (anchor.getAttribute('href') || '') : '';
				msgEl.textContent = '';
				modal.classList.remove('hidden');
				if (hasText) jaBox.focus();
				else if (linkBox) linkBox.focus();
			}, true);

			function closeModal() { modal.classList.add('hidden'); activeEditItem = null; }
			document.getElementById('khVisualTrClose').addEventListener('click', closeModal);
			document.getElementById('khVisualTrCancel').addEventListener('click', closeModal);

			async function submitTextOverride(newVal, newLinkVal, isReset) {
				if (!activeEditItem) return;
				saveBtn.disabled = true;
				if (resetBtn) resetBtn.disabled = true;
				msgEl.textContent = isReset ? 'Resetting...' : 'Saving...';
				try {
					var ok = true;
					if (activeEditItem.hasText) {
						var fd = new FormData();
						fd.append('action', 'kh_edu_save_inline_ja');
						fd.append('nonce', SAVE_NONCE);
						fd.append('lang', activeEditItem.editLang);
						fd.append('orig_lang', activeEditItem.origLang);
						fd.append('source', activeEditItem.source);
						fd.append('en', activeEditItem.source);
						fd.append('value', newVal);
						if (activeEditItem.editLang === 'ja') fd.append('ja', newVal);

						var res = await fetch(AJAX_URL, { method: 'POST', body: fd, credentials: 'same-origin' });
						var json = await res.json();
						if (json && json.success) {
							var srcNorm = activeEditItem.source;
							var srcKey = srcNorm.toLowerCase();

							if (activeEditItem.editLang === 'en') {
								if (newVal) {
									enOverrideMap[srcNorm] = newVal;
									enOverrideMap[srcKey] = newVal;
								} else {
									delete enOverrideMap[srcNorm];
									delete enOverrideMap[srcKey];
								}
							} else if (activeEditItem.origLang === 'ja') {
								if (newVal) {
									jaOverrideMap[srcNorm] = newVal;
									jaOverrideMap[srcKey] = newVal;
								} else {
									delete jaOverrideMap[srcNorm];
									delete jaOverrideMap[srcKey];
								}
							} else {
								if (newVal) {
									manualEnToJa[srcKey] = newVal;
									manualJaToEn[newVal] = srcNorm;
								} else {
									delete manualEnToJa[srcKey];
								}
							}
							applyTranslationProgress(currentRatio);
						} else {
							ok = false;
						}
					}

					if (activeEditItem.linkKey) {
						var saveUrl = isReset ? '' : String(newLinkVal || '').trim();
						if (!isReset && saveUrl === activeEditItem.origHref) {
							// Unchanged from original; no need to store duplicate override unless clearing
						} else {
							var lRes = await saveVisualMediaOverride('link', activeEditItem.linkKey, saveUrl, 0, '');
							if (!lRes || !lRes.success) ok = false;
						}
					}

					if (ok) {
						msgEl.textContent = isReset ? 'Reset!' : 'Saved!';
						setTimeout(closeModal, 400);
					} else {
						msgEl.textContent = 'Error saving.';
					}
				} catch(err) {
					msgEl.textContent = 'Network error.';
				} finally {
					saveBtn.disabled = false;
					if (resetBtn) resetBtn.disabled = false;
				}
			}

			saveBtn.addEventListener('click', function(){
				submitTextOverride(jaBox.value.trim(), linkBox ? linkBox.value.trim() : '', false);
			});
			if (resetBtn) {
				resetBtn.addEventListener('click', function(){
					submitTextOverride('', '', true);
				});
			}
		}

		document.addEventListener('DOMContentLoaded', function(){
			initMediaElements();
			applyMediaOverrides();
			initVisualEditor();

			document.querySelectorAll('.kh-lang-switcher').forEach(function(sw){
				var dragging = false;
				var moved = false;
				var startX = 0;
				var startRatioDrag = 0;
				var downBtn = null;

				sw.addEventListener('pointerdown', function(e){
					if (e.button && e.button !== 0) return;
					if (animRaf) { cancelAnimationFrame(animRaf); animRaf = null; }
					dragging = true;
					moved = false;
					startX = e.clientX;
					startRatioDrag = currentRatio;
					downBtn = e.target.closest('.kh-lang-btn');
					ensureAllTranslations();
				});

				window.addEventListener('pointermove', function(e){
					if (!dragging) return;
					var dx = e.clientX - startX;
					if (!moved && Math.abs(dx) > 4) {
						moved = true;
						sw.classList.add('is-dragging');
					}
					if (!moved) return;
					var rect = sw.getBoundingClientRect();
					var track = Math.max(60, rect.width - 44);
					var r = Math.max(0, Math.min(1, startRatioDrag + (dx / track)));
					positionAllThumbs(r);
					applyTranslationProgress(r);
				});

				function endDrag() {
					if (!dragging) return;
					dragging = false;
					sw.classList.remove('is-dragging');
					if (moved) {
						var r = currentRatio;
						if (r < 0.16) {
							switchLang('en');
						} else if (r > 0.84) {
							localStorage.setItem(STORAGE_KEY, 'ja');
							currentLang = 'ja';
							ensureAllTranslations().then(function(){
								animateToRatio(1, 260);
								setActiveButtons('ja', false);
							});
						} else {
							currentLang = 'half';
							ensureAllTranslations().then(function(){
								animateToRatio(0.5, 220);
								setActiveButtons('half', false);
							});
						}
					} else if (downBtn) {
						switchLang(downBtn.getAttribute('data-kh-lang') || 'en');
					}
					downBtn = null;
				}

				window.addEventListener('pointerup', endDrag);
				window.addEventListener('pointercancel', endDrag);
			});

			window.addEventListener('resize', function(){
				positionAllThumbs(currentRatio);
				if (visualEditOn) refreshVisualMediaOverlays();
			});

			var saved = localStorage.getItem(STORAGE_KEY) || 'en';
			if (saved === 'ja') {
				currentLang = 'ja';
				positionAllThumbs(1);
				applyTranslationProgress(1);
				ensureAllTranslations().then(function(){
					applyTranslationProgress(1);
					setActiveButtons('ja', false);
				});
			} else {
				currentLang = 'en';
				positionAllThumbs(0);
				applyTranslationProgress(0);
				setActiveButtons('en', false);
				ensureAllTranslations().then(function(){
					applyTranslationProgress(0);
				});
			}
		});
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'kh_output_edu_translator_scripts', 40 );
