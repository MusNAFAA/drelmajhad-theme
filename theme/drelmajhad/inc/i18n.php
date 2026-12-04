<?php
/**
 * Dictionnaire des libellés du thème (FR / AR).
 * ⚠️ Textes arabes à faire relire. Descriptions des examens et hadith à valider par le Dr El Majhad.
 */
defined( 'ABSPATH' ) || exit;

function elm_strings() {
	static $s = null;
	if ( null !== $s ) {
		return $s;
	}
	$s = array(
		// Identité.
		'doctor'         => array( 'Dr Amine El Majhad', 'الدكتور أمين المجهد' ),
		'role'           => array( 'Cardiologue à Témara', 'طبيب القلب والشرايين بتمارة' ),
		'specialty'      => array( 'Cardiologie et maladies vasculaires', 'أمراض القلب والشرايين' ),
		'city'           => array( 'Témara', 'تمارة' ),
		// Navigation.
		'nav_exams'      => array( 'Examens', 'الفحوصات' ),
		'nav_cabinet'    => array( 'Le cabinet', 'العيادة' ),
		'nav_parcours'   => array( 'Parcours', 'المسار' ),
		'nav_hours'      => array( 'Horaires et accès', 'المواعيد والعنوان' ),
		'menu'           => array( 'Menu', 'القائمة' ),
		'skip'           => array( 'Aller au contenu', 'الانتقال إلى المحتوى' ),
		'main_nav'       => array( 'Navigation principale', 'القائمة الرئيسية' ),
		'lang_switch'    => array( 'Changer de langue', 'تغيير اللغة' ),
		'contact_bar'    => array( 'Contacter le cabinet', 'اتصال سريع' ),
		// Statut d'ouverture.
		'open_today'     => array( "Ouvert aujourd'hui de %1\$s à %2\$s", 'مفتوح اليوم من %1$s إلى %2$s' ),
		'opens_at'       => array( 'Ouvre %1$s à %2$s', 'يفتح %1$s على الساعة %2$s' ),
		'closed_now'     => array( 'Fermé pour le moment', 'مغلق حاليًا' ),
		'today'          => array( "aujourd'hui", 'اليوم' ),
		'tomorrow'       => array( 'demain', 'غدًا' ),
		// Hero.
		'hero_title'     => array( 'Cardiologie et maladies vasculaires à Témara', 'أمراض القلب والشرايين بتمارة' ),
		'hero_lead'      => array(
			'Le Dr Amine El Majhad vous reçoit au cabinet, quartier Al Wifak, pour la consultation de cardiologie et les explorations du cœur et des vaisseaux.',
			'يستقبلكم الدكتور أمين المجهد في عيادته بحي الوفاق للاستشارة في أمراض القلب وفحوصات القلب والأوعية الدموية.',
		),
		'call'           => array( 'Appeler le cabinet', 'اتصلوا بالعيادة' ),
		'whatsapp'       => array( 'Écrire sur WhatsApp', 'واتساب' ),
		'rdv_note'       => array( 'Rendez-vous par téléphone, du lundi au vendredi.', 'المواعيد عبر الهاتف، من الاثنين إلى الجمعة.' ),
		'portrait_alt'   => array( 'Le Dr Amine El Majhad en blouse, stéthoscope autour du cou', 'الدكتور أمين المجهد بالوزرة البيضاء' ),
		'portrait_cap'   => array( 'Cardiologue, ancien résident du CHU Ibn Sina', 'طبيب القلب، طبيب مقيم سابق بالمركز الاستشفائي ابن سينا' ),
		// Examens.
		'exams_title'    => array( 'Les examens réalisés au cabinet', 'الفحوصات المتوفرة بالعيادة' ),
		'exams_intro'    => array(
			"Le cardiologue choisit l'examen utile selon vos symptômes, votre tension ou la demande de votre médecin traitant. La plupart se font le jour de la consultation.",
			'يختار الطبيب الفحص المناسب حسب الأعراض أو ضغط الدم أو طلب الطبيب المعالج، ويُجرى أغلبها يوم الاستشارة.',
		),
		// Cabinet.
		'cabinet_title'  => array( 'Le cabinet', 'العيادة' ),
		'cabinet_text'   => array(
			"Au premier étage, boulevard Abdelkrim Al Khateb, à Al Wifak : une salle d'attente au calme et une salle d'examen équipée pour l'ECG et l'échographie.",
			'في الطابق الأول بشارع عبد الكريم الخطيب، حي الوفاق: قاعة انتظار هادئة وقاعة فحص مجهزة لتخطيط القلب والفحص بالصدى.',
		),
		'alt_couloir'    => array( "Couloir du cabinet orné d'un tracé ECG et de cœurs peints en bleu", 'رواق العيادة مزين برسم تخطيط القلب وقلوب زرقاء' ),
		'alt_examen'     => array( "Salle d'examen avec échographe et table d'examen", 'قاعة الفحص بجهاز الصدى' ),
		'alt_attente'    => array( "Salle d'attente aux canapés bleus", 'قاعة الانتظار' ),
		'alt_examen2'    => array( "Salle d'examen, autre vue", 'قاعة الفحص' ),
		'alt_dr_pro'     => array( 'Le Dr Amine El Majhad au Complexe Médical Al Wifak', 'الدكتور أمين المجهد بالمجمع الطبي الوفاق' ),
		'alt_docteur'    => array( 'Le Dr Amine El Majhad devant la calligraphie du cabinet', 'الدكتور أمين المجهد أمام لوحة الخط بالعيادة' ),
		'hadith_tr'      => array( "« Il y a dans le corps un morceau de chair : s'il est sain, tout le corps est sain ; s'il se corrompt, tout le corps se corrompt. C'est le cœur. »", '' ),
		'hadith_src'     => array( 'Hadith rapporté par Al-Boukhari et Mouslim, calligraphié au mur du cabinet.', 'رواه البخاري ومسلم، مكتوب على جدار العيادة.' ),
		// Parcours.
		'parcours_title' => array( 'Parcours', 'المسار' ),
		// Horaires et accès.
		'hours_title'    => array( 'Horaires', 'مواعيد العمل' ),
		'access_title'   => array( 'Accès', 'العنوان' ),
		'closed'         => array( 'Fermé', 'مغلق' ),
		'and'            => array( 'et', 'و' ),
		'today_mark'     => array( "aujourd'hui", 'اليوم' ),
		'map_note'       => array( 'La carte Google se charge seulement si vous la demandez.', 'لا يتم تحميل خريطة Google إلا عند طلبها.' ),
		'map_show'       => array( 'Afficher la carte', 'عرض الخريطة' ),
		'map_title'      => array( 'Carte : cabinet du Dr Amine El Majhad', 'خريطة عيادة الدكتور أمين المجهد' ),
		'directions'     => array( 'Itinéraire', 'الاتجاهات' ),
		// Pied de page.
		'disclaimer'     => array( 'Les informations de ce site sont générales et ne remplacent pas une consultation.', 'المعلومات الواردة في هذا الموقع عامة ولا تعوض الاستشارة الطبية.' ),
		'legal'          => array( 'Mentions légales', 'الإشعار القانوني' ),
		'privacy'        => array( 'Confidentialité', 'سياسة الخصوصية' ),
		'legal_nav'      => array( 'Informations légales', 'معلومات قانونية' ),
		// 404.
		'404_title'      => array( 'Page introuvable', 'الصفحة غير موجودة' ),
		'404_text'       => array( "Cette adresse ne correspond à aucune page. Les coordonnées du cabinet sont sur l'accueil.", 'هذا الرابط لا يطابق أي صفحة. تجدون معلومات العيادة في الصفحة الرئيسية.' ),
		'404_back'       => array( "Retour à l'accueil", 'العودة إلى الصفحة الرئيسية' ),
		// Jours.
		'day_1'          => array( 'Lundi', 'الاثنين' ),
		'day_2'          => array( 'Mardi', 'الثلاثاء' ),
		'day_3'          => array( 'Mercredi', 'الأربعاء' ),
		'day_4'          => array( 'Jeudi', 'الخميس' ),
		'day_5'          => array( 'Vendredi', 'الجمعة' ),
		'day_6'          => array( 'Samedi', 'السبت' ),
		'day_7'          => array( 'Dimanche', 'الأحد' ),
		// Métadonnées.
		'meta_desc'      => array(
			'Dr Amine El Majhad, cardiologue à Témara (Al Wifak) : consultation de cardiologie, ECG, échographie cardiaque-Doppler, Doppler vasculaire, Holter et épreuve d\'effort.',
			'الدكتور أمين المجهد، طبيب القلب والشرايين بتمارة (حي الوفاق): استشارة، تخطيط القلب، الفحص بالصدى ودوبلر القلب والأوعية، الهولتر واختبار الجهد.',
		),
	);
	return $s;
}

/** Examens réalisés au cabinet : [ titre, description ]. */
function elm_exams() {
	return 'ar' === elm_lang()
		? array(
			array( 'تخطيط القلب الكهربائي (ECG)', 'تسجيل النشاط الكهربائي للقلب في دقائق.' ),
			array( 'الفحص بالصدى ودوبلر القلب', 'صور للقلب وصماماته بالموجات فوق الصوتية، دون ألم.' ),
			array( 'دوبلر الأوعية الدموية', 'دراسة جريان الدم في الشرايين والأوردة.' ),
			array( 'هولتر تخطيط القلب', 'جهاز صغير يسجل نبض القلب طيلة 24 أو 48 أو 72 ساعة، في حياتكم اليومية.' ),
			array( 'هولتر ضغط الدم', 'قياس آلي لضغط الدم على مدى 24 ساعة.' ),
			array( 'اختبار الجهد', 'تخطيط القلب أثناء مجهود تدريجي تحت مراقبة الطبيب.' ),
		)
		: array(
			array( 'Électrocardiogramme (ECG)', "Enregistrement de l'activité électrique du cœur, en quelques minutes, allongé." ),
			array( 'Échographie cardiaque-Doppler', 'Images du cœur, de ses cavités et de ses valves par ultrasons, sans douleur.' ),
			array( 'Doppler vasculaire', 'Étude de la circulation du sang dans les artères et les veines.' ),
			array( 'Holter ECG', 'Un petit boîtier enregistre le rythme du cœur pendant 24, 48 ou 72 heures, dans votre vie de tous les jours.' ),
			array( 'Holter tensionnel (MAPA)', 'Mesure automatique de la tension artérielle sur 24 heures, dans la vie de tous les jours.' ),
			array( "Épreuve d'effort", "ECG enregistré pendant un effort progressif, sous la surveillance du médecin." ),
		);
}

/** Parcours : [ diplôme ou fonction, lieu ]. */
function elm_parcours() {
	return 'ar' === elm_lang()
		? array(
			array( 'الدكتوراه في الطب ودبلوم التخصص', 'كلية الطب والصيدلة، الرباط' ),
			array( 'طبيب مقيم سابق', 'المركز الاستشفائي الجامعي ابن سينا، الرباط' ),
			array( 'طبيب داخلي سابق', 'المركز الاستشفائي الجامعي غابرييل مونبيي، كليرمون فيران' ),
			array( 'دبلوم الفحص بالصدى للقلب', 'كلية الطب، بوردو' ),
			array( 'تكوين في ارتفاع ضغط الدم', 'جامعة هارفارد' ),
			array( 'دبلوم جامعي مشترك في أمراض التنفس أثناء النوم', 'كلية الطب، فاس' ),
			array( 'American Board Review', 'مايو كلينك، روتشستر (الولايات المتحدة)' ),
		)
		: array(
			array( 'Doctorat en médecine et diplôme national de spécialité', 'Faculté de médecine, Rabat' ),
			array( 'Ancien médecin résident', 'CHU Ibn Sina, Rabat' ),
			array( 'Ancien interne', 'CHU Gabriel-Montpied, Clermont-Ferrand' ),
			array( "Diplôme d'échocardiographie", 'Faculté de médecine, Bordeaux' ),
			array( 'Formation en hypertension artérielle', 'Université Harvard' ),
			array( 'Diplôme interuniversitaire en pathologie respiratoire du sommeil', 'Faculté de médecine, Fès' ),
			array( 'American Board Review', 'Mayo Clinic, Rochester (États-Unis)' ),
		);
}

/** Libellé dans la langue courante. */
function t( $key ) {
	$s = elm_strings();
	if ( ! isset( $s[ $key ] ) ) {
		return $key;
	}
	return 'ar' === elm_lang() ? $s[ $key ][1] : $s[ $key ][0];
}

/** Affiche un libellé échappé. */
function te( $key ) {
	echo esc_html( t( $key ) );
}
