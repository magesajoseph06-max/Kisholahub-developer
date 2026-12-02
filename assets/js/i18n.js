/**
 * Lugha mbili: Kiswahili (default) na Kiingereza.
 * Weka data-i18n="key" kwenye element yoyote — maandishi yake
 * yatabadilishwa moja kwa moja. Kwa placeholder: data-i18n-ph="key".
 */
const TRANSLATIONS = {
  en: {
    nav_home: 'Home', nav_projects: 'Projects', nav_learn: 'Learn', nav_classroom: 'Classroom',
    login: 'Login', register: 'Register', logout: 'Logout', dashboard: 'Dashboard',
    search_placeholder: 'Search projects, courses, materials...',

    hero_kicker: 'Welcome to Kishola Developer Hub',
    hero_upload: 'Upload Your Project', hero_learn: 'Start Learning',
    feat_learn_t: 'Learn', feat_learn_d: 'Access courses, notes, assignments and past papers.',
    feat_build_t: 'Build', feat_build_d: 'Upload your projects and showcase your work.',
    feat_deploy_t: 'Deploy', feat_deploy_d: 'Request deployment support and track your status.',
    feat_connect_t: 'Connect', feat_connect_d: 'Ask questions, get answers and help others.',
    feat_showcase_t: 'Showcase', feat_showcase_d: 'Explore projects from other developers.',

    featured_projects: 'Featured Projects', view_all: 'View All', by: 'By',
    stats_title: 'Our Community in Numbers',
    stats_users: 'Registered Users', stats_projects: 'Projects Uploaded',
    stats_deploy: 'Deployment Requests', stats_materials: 'Learning Materials',

    search_title: 'Find learning materials',
    search_hint: 'Search by subject, course code (e.g. CP224) or title — no account needed.',
    all_subjects: 'All subjects', all_types: 'All types',
    type_past_paper: 'Past Paper', type_notes: 'Notes', type_material: 'Material', type_assignment: 'Assignment',
    view: 'View', answers_available: 'Answers included', no_results: 'No materials found.',
    question_file: 'View questions', view_notes: 'View notes', view_file: 'View file',
    view_answers: 'View answers', answer_file: 'Answer file (optional)', answer_not_uploaded: 'Answers not uploaded',
    uploaded_on: 'Uploaded', upload_published_hint: 'After upload, the question file and any answer file are available immediately.',
    upload_published_now: 'Uploaded successfully. It is now available in the materials library.',
    material_fields_required: 'Choose a subject, enter a title, and select the question/material file.',
    subjects_unavailable: 'Subjects could not be loaded.', projects_unavailable: 'Projects could not be loaded.',
    stats_unavailable: 'Statistics could not be loaded.', materials_unavailable: 'Materials could not be loaded.',
    remove_failed: 'Could not remove this material.',

    footer_tagline: 'Learn Today, Build Tomorrow.', footer_rights: 'All rights reserved.',

    welcome_back: 'Welcome back', login_sub: 'Sign in to continue to your projects and courses.',
    identifier: 'Email or username', password: 'Password', forgot_password: 'Forgot password?',
    no_account: "Don't have an account?", create_account: 'Create an account',
    full_name: 'Full name', username: 'Username', email: 'Email', phone: 'Phone number',
    confirm_password: 'Confirm password', have_account: 'Already have an account?', sign_in: 'Sign in',
    register_free: 'It’s free for students and developers.',

    my_projects: 'My Projects', upload_project: 'Upload Project', request_deployment: 'Request Deployment',
    my_deployments: 'My Deployments', project_name: 'Project name', category: 'Category',
    description: 'Description', technology: 'Technology', version: 'Version', github_url: 'GitHub URL (optional)',
    zip_file: 'Project ZIP', sql_file: 'Database SQL (optional)', submit: 'Submit', live_url: 'Live URL',
    status_pending_review: 'Pending review', status_approved: 'Approved', status_rejected: 'Rejected',
    status_pending: 'Pending', status_reviewing: 'Reviewing', status_processing: 'Processing',
    status_deployed: 'Deployed', status_failed: 'Failed',

    admin_panel: 'Admin Panel', admin_console: 'Admin Console', admin_workspace: 'Workspace',
    admin_materials_hint: 'Manage learning files', admin_deployments_hint: 'Review delivery requests',
    admin_admins_hint: 'Manage team access', admin_settings_hint: 'Brand and site controls',
    manage_materials: 'Manage Materials', manage_subjects: 'Subjects',
    manage_deployments: 'Deployment Requests', manage_admins: 'Manage Admins', site_settings: 'Site Settings',
    upload_material: 'Upload Material', title: 'Title', year: 'Year (optional)', file: 'File',
    answer_file: 'Answer file (optional)', subject: 'Subject',
    add_admin: 'Add Admin', suspend: 'Suspend', activate: 'Activate', remove: 'Remove',
    branding: 'Branding', logo: 'Logo', background_image: 'Background Image', upload: 'Upload',
    contact_settings: 'Contact & Social Links', whatsapp: 'WhatsApp', facebook: 'Facebook',
    instagram: 'Instagram', youtube: 'YouTube', address: 'Address', save_changes: 'Save changes',

    admin_area: 'ADMIN AREA', admin_overview: 'System overview', admin_overview_hint: 'Review important activity and service status at a glance.',
    admin_open_requests: 'Open requests', admin_summary: 'Overview', admin_library: 'Library', admin_system: 'System',
    admin_users: 'Users', admin_projects: 'Projects', admin_requests: 'Requests', admin_resources: 'Resources',
    admin_registered_students: 'registered students', admin_submitted_projects: 'submitted projects', admin_deployment_requests: 'deployment requests', admin_library_items: 'library items',
    admin_recent_projects: 'Recent projects', admin_view_all: 'View all', admin_project: 'Project', admin_owner: 'Owner', admin_status: 'Status',
    admin_activity: 'System activity', admin_students_in_system: 'students are in the system', admin_projects_submitted: 'projects have been submitted', admin_requests_pending: 'requests need follow-up',
    admin_no_projects: 'No projects yet.', admin_loading: 'Loading...', admin_technology_missing: 'Technology not specified',
  },
  sw: {
    nav_home: 'Nyumbani', nav_projects: 'Miradi', nav_learn: 'Jifunze', nav_classroom: 'Darasani',
    login: 'Ingia', register: 'Jisajili', logout: 'Toka', dashboard: 'Dashibodi',
    search_placeholder: 'Tafuta miradi, kozi, materials...',

    hero_kicker: 'Karibu Kishola Developer Hub',
    hero_upload: 'Pakia Mradi Wako', hero_learn: 'Anza Kujifunza',
    feat_learn_t: 'Jifunze', feat_learn_d: 'Pata kozi, notes, assignments na past papers.',
    feat_build_t: 'Jenga', feat_build_d: 'Pakia miradi yako na uonyeshe kazi zako.',
    feat_deploy_t: 'Sambaza', feat_deploy_d: 'Omba msaada wa deployment na fuatilia hali.',
    feat_connect_t: 'Ungana', feat_connect_d: 'Uliza maswali, pata majibu na saidia wengine.',
    feat_showcase_t: 'Onyesha', feat_showcase_d: 'Angalia miradi ya developers wengine.',

    featured_projects: 'Miradi Maarufu', view_all: 'Angalia Yote', by: 'Na',
    stats_title: 'Jamii Yetu kwa Namba',
    stats_users: 'Watumiaji Waliojisajili', stats_projects: 'Miradi Iliyopakiwa',
    stats_deploy: 'Maombi ya Deployment', stats_materials: 'Materials za Kujifunza',

    search_title: 'Tafuta materials za masomo',
    search_hint: 'Tafuta kwa somo, course code (mfano CP224) au kichwa — hauhitaji akaunti.',
    all_subjects: 'Masomo yote', all_types: 'Aina zote',
    type_past_paper: 'Past Paper', type_notes: 'Notes', type_material: 'Material', type_assignment: 'Assignment',
    view: 'Tazama', answers_available: 'Ina majibu', no_results: 'Hakuna material lililopatikana.',
    question_file: 'Tazama maswali', view_notes: 'Tazama notes', view_file: 'Tazama faili',
    view_answers: 'Tazama majibu', answer_file: 'Faili la majibu (hiari)', answer_not_uploaded: 'Majibu hayajapakiwa',
    uploaded_on: 'Imepakiwa', upload_published_hint: 'Baada ya kupakia, faili la maswali na majibu (kama yapo) hupatikana mara moja.',
    upload_published_now: 'Imepakiwa vizuri na sasa inaonekana kwenye maktaba ya materials.',
    material_fields_required: 'Chagua somo, andika kichwa na chagua faili la maswali/material.',
    subjects_unavailable: 'Masomo hayakuweza kupakiwa.', projects_unavailable: 'Miradi haikuweza kupakiwa.',
    stats_unavailable: 'Takwimu hazikuweza kupakiwa.', materials_unavailable: 'Materials hazikuweza kupakiwa.',
    remove_failed: 'Material hii haikuweza kuondolewa.',

    footer_tagline: 'Jifunze Leo, Jenga Kesho.', footer_rights: 'Haki zote zimehifadhiwa.',

    welcome_back: 'Karibu tena', login_sub: 'Ingia kuendelea na miradi na masomo yako.',
    identifier: 'Barua pepe au jina la mtumiaji', password: 'Nenosiri', forgot_password: 'Umesahau nenosiri?',
    no_account: 'Huna akaunti?', create_account: 'Fungua akaunti',
    full_name: 'Jina kamili', username: 'Jina la mtumiaji', email: 'Barua pepe', phone: 'Namba ya simu',
    confirm_password: 'Thibitisha nenosiri', have_account: 'Tayari una akaunti?', sign_in: 'Ingia',
    register_free: 'Ni bure kwa wanafunzi na developers.',

    my_projects: 'Miradi Yangu', upload_project: 'Pakia Mradi', request_deployment: 'Omba Deployment',
    my_deployments: 'Deployment Zangu', project_name: 'Jina la mradi', category: 'Kundi',
    description: 'Maelezo', technology: 'Teknolojia', version: 'Toleo', github_url: 'GitHub URL (hiari)',
    zip_file: 'ZIP ya mradi', sql_file: 'Database SQL (hiari)', submit: 'Tuma', live_url: 'Live URL',
    status_pending_review: 'Inasubiri ukaguzi', status_approved: 'Imeidhinishwa', status_rejected: 'Imekataliwa',
    status_pending: 'Inasubiri', status_reviewing: 'Inakaguliwa', status_processing: 'Inashughulikiwa',
    status_deployed: 'Imesambazwa', status_failed: 'Imeshindikana',

    admin_panel: 'Paneli ya Admin', admin_console: 'Admin Console', admin_workspace: 'Eneo la Usimamizi',
    admin_materials_hint: 'Simamia mafaili ya kujifunza', admin_deployments_hint: 'Kagua maombi ya deployment',
    admin_admins_hint: 'Simamia ruhusa za timu', admin_settings_hint: 'Brand na mipangilio ya mfumo',
    manage_materials: 'Simamia Materials', manage_subjects: 'Masomo',
    manage_deployments: 'Maombi ya Deployment', manage_admins: 'Simamia Admins', site_settings: 'Mipangilio',
    upload_material: 'Pakia Material', title: 'Kichwa', year: 'Mwaka (hiari)', file: 'Faili',
    answer_file: 'Faili la majibu (hiari)', subject: 'Somo',
    add_admin: 'Ongeza Admin', suspend: 'Zuia', activate: 'Rejesha', remove: 'Ondoa',
    branding: 'Muonekano wa Mfumo', logo: 'Logo', background_image: 'Background Image', upload: 'Pakia',
    contact_settings: 'Mawasiliano na Social Links', whatsapp: 'WhatsApp', facebook: 'Facebook',
    instagram: 'Instagram', youtube: 'YouTube', address: 'Mahali', save_changes: 'Hifadhi mabadiliko',

    admin_area: 'ENEO LA ADMIN', admin_overview: 'Muhtasari wa mfumo', admin_overview_hint: 'Angalia shughuli muhimu na hali ya huduma kwa haraka.',
    admin_open_requests: 'Fungua maombi', admin_summary: 'Muhtasari', admin_library: 'Maktaba', admin_system: 'Mfumo',
    admin_users: 'Watumiaji', admin_projects: 'Miradi', admin_requests: 'Maombi', admin_resources: 'Rasilimali',
    admin_registered_students: 'wanafunzi waliosajiliwa', admin_submitted_projects: 'iliyowasilishwa', admin_deployment_requests: 'ya uchapishaji', admin_library_items: 'zilizo kwenye maktaba',
    admin_recent_projects: 'Miradi ya karibuni', admin_view_all: 'Tazama yote', admin_project: 'Mradi', admin_owner: 'Mmiliki', admin_status: 'Hali',
    admin_activity: 'Shughuli za mfumo', admin_students_in_system: 'wanafunzi wako kwenye mfumo', admin_projects_submitted: 'miradi imewasilishwa', admin_requests_pending: 'maombi yanasubiri ufuatiliaji',
    admin_no_projects: 'Hakuna miradi bado.', admin_loading: 'Inapakia...', admin_technology_missing: 'Teknolojia haijawekwa',
  },
};

const i18n = {
  lang() { return localStorage.getItem('kishola_lang') || 'sw'; },
  setLang(l) { localStorage.setItem('kishola_lang', l); document.documentElement.lang = l; i18n.apply(); },
  toggle() { i18n.setLang(i18n.lang() === 'sw' ? 'en' : 'sw'); },
  t(key) { return (TRANSLATIONS[i18n.lang()] || {})[key] || key; },
  apply(root) {
    const scope = root || document;
    scope.querySelectorAll('[data-i18n]').forEach((el) => { el.textContent = i18n.t(el.getAttribute('data-i18n')); });
    scope.querySelectorAll('[data-i18n-ph]').forEach((el) => { el.setAttribute('placeholder', i18n.t(el.getAttribute('data-i18n-ph'))); });
    document.querySelectorAll('.lang-toggle-label').forEach((el) => { el.textContent = i18n.lang() === 'sw' ? 'EN' : 'SW'; });
  },
};
document.addEventListener('DOMContentLoaded', () => i18n.apply());
