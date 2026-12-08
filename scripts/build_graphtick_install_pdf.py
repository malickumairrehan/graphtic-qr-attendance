from pathlib import Path
from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import mm
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, Image, PageBreak, Table, TableStyle, KeepTogether

ROOT = Path(__file__).resolve().parents[1]
OUT = ROOT / 'docs' / 'deployment' / 'GRAPHTICK_ONLINE_HOSTINGER_INSTALLATION_GUIDE.pdf'
OUT.parent.mkdir(parents=True, exist_ok=True)

SCREENSHOTS = [
    ('Hostinger file manager and subdomain folder', Path(r'C:\Users\Maliks\AppData\Local\Temp\codex-clipboard-a305491c-da92-41e9-8275-d90f8dcca101.png')),
    ('Create the subdomain with a dedicated public folder', Path(r'C:\Users\Maliks\AppData\Local\Temp\codex-clipboard-ba32c670-c2ef-480a-b315-5ab75eba123b.png')),
    ('Extract the uploaded release archive', Path(r'C:\Users\Maliks\AppData\Local\Temp\codex-clipboard-199ab770-8d1f-48e4-9f6e-2e9c9853ad8f.png')),
    ('Application public directory contents', Path(r'C:\Users\Maliks\AppData\Local\Temp\codex-clipboard-1754b7c8-11ee-46eb-a64f-07fcbbd28241.png')),
    ('Hostinger database management', Path(r'C:\Users\Maliks\AppData\Local\Temp\codex-clipboard-87f4af18-31c4-4b3e-94da-716fd3ec5e78.png')),
    ('Successful schema import in phpMyAdmin', Path(r'C:\Users\Maliks\AppData\Local\Temp\codex-clipboard-653be9fd-ce2a-46be-9de4-97f1a77a461f.png')),
    ('Successful Super Administrator creation', Path(r'C:\Users\Maliks\AppData\Local\Temp\codex-clipboard-1992e590-8ea8-4487-8b95-ed3ae4660047.png')),
]

styles = getSampleStyleSheet()
styles.add(ParagraphStyle(name='CoverTitle', parent=styles['Title'], alignment=TA_CENTER, fontSize=25, leading=30, textColor=colors.HexColor('#102a43'), spaceAfter=8))
styles.add(ParagraphStyle(name='CoverSub', parent=styles['Normal'], alignment=TA_CENTER, fontSize=12, leading=17, textColor=colors.HexColor('#0f766e'), spaceAfter=18))
styles.add(ParagraphStyle(name='H1x', parent=styles['Heading1'], fontSize=17, leading=21, textColor=colors.HexColor('#102a43'), spaceBefore=13, spaceAfter=7))
styles.add(ParagraphStyle(name='H2x', parent=styles['Heading2'], fontSize=12.5, leading=16, textColor=colors.HexColor('#0f766e'), spaceBefore=9, spaceAfter=5))
styles.add(ParagraphStyle(name='Bodyx', parent=styles['BodyText'], fontSize=9.4, leading=14, spaceAfter=5))
styles.add(ParagraphStyle(name='Smallx', parent=styles['BodyText'], fontSize=8, leading=11, textColor=colors.HexColor('#475569'), spaceAfter=4))
styles.add(ParagraphStyle(name='Step', parent=styles['BodyText'], fontSize=9.4, leading=14, leftIndent=10, firstLineIndent=-10, spaceAfter=4))

def P(text, style='Bodyx'):
    return Paragraph(text, styles[style])

def step(number, text):
    return P(f'<b>{number}.</b> {text}', 'Step')

def screenshot(caption, path):
    if not path.exists():
        return [P(f'<i>Reference screenshot not available on this computer: {caption}</i>', 'Smallx')]
    img = Image(str(path))
    img._restrictSize(170 * mm, 91 * mm)
    return [Spacer(1, 3), img, P(f'<b>Screenshot:</b> {caption}', 'Smallx'), Spacer(1, 6)]

def footer(canvas, doc):
    canvas.saveState()
    canvas.setStrokeColor(colors.HexColor('#dbe4ee'))
    canvas.line(18 * mm, 13 * mm, 192 * mm, 13 * mm)
    canvas.setFont('Helvetica', 7.5)
    canvas.setFillColor(colors.HexColor('#64748b'))
    canvas.drawString(18 * mm, 8 * mm, 'GraphTick Attendance Management System | Online deployment guide')
    canvas.drawRightString(192 * mm, 8 * mm, f'Page {doc.page}')
    canvas.restoreState()

story = []
story += [Spacer(1, 22 * mm), P('GraphTick Attendance Management System', 'CoverTitle'), P('Online Deployment Guide — Hostinger hPanel', 'CoverSub')]
story += [P('<b>Brand:</b> GraphTick &nbsp; | &nbsp; <b>Website:</b> https://graphtick.com/ &nbsp; | &nbsp; <b>Deployment example:</b> sam.curtainmakerinriyadh.shop', 'Bodyx')]
story += [Spacer(1, 8), P('This guide records the verified online deployment workflow used for a customer-owned Hostinger subdomain. It is written for a beginner and avoids publishing passwords, API keys, or private credentials.', 'Bodyx')]
story += [Spacer(1, 12), P('<b>Important:</b> Replace the example subdomain and database values with the values shown in your own Hostinger account. Never send database passwords in screenshots or video.', 'Smallx'), PageBreak()]

story += [P('1. Before you begin', 'H1x')]
story += [step(1, 'Confirm that your Hostinger plan supports PHP 8.2+, PHP PDO MySQL, GD, Mbstring, ZIP, DOM, Fileinfo, and Composer dependencies.')]
story += [step(2, 'Have access to hPanel, File Manager, MySQL Database Management, phpMyAdmin, and SSL settings.')]
story += [step(3, 'Prepare a separate application database and a restricted database user. Do not use a public or shared database account.')]
story += [step(4, 'Keep a backup of the existing website and database before uploading or replacing files.')]
story += [P('<b>Never upload publicly:</b> the repository .git directory, database backups, private developer files, private keys, or an unprotected .env file. The .env file must remain outside the public directory.', 'Smallx')]

story += [P('2. Create the subdomain and document root', 'H1x')]
story += [step(1, 'In Hostinger hPanel, open Websites → Domains → Subdomains.')]
story += [step(2, 'Enter the subdomain name, for example <b>sam</b>, and select your main domain.')]
story += [step(3, 'Enable Custom folder for subdomain and use a dedicated folder such as <b>/sam/public</b>. Leave “Use public_html directory” unchecked when using this dedicated folder.')]
story += [step(4, 'Create the subdomain. The resulting public path should be similar to <b>/home/YOUR_ACCOUNT/domains/YOUR_DOMAIN/public_html/sam/public</b>.')]
story += screenshot(*SCREENSHOTS[1])
story += [P('<b>Why this matters:</b> the application source, configuration, vendor libraries, and .env stay outside the web root. Only the contents of the project’s public directory are directly served by the subdomain.', 'Smallx')]

story += [P('3. Upload and place the application files', 'H1x')]
story += [step(1, 'Create or open the private application directory, for example <b>public_html/sam</b>.')]
story += [step(2, 'Upload the project ZIP archive to that private directory and extract it there.')]
story += [step(3, 'Move the contents of the project’s <b>public</b> folder into the subdomain public folder: <b>public_html/sam/public</b>.')]
story += [step(4, 'Keep app, config, database, storage, vendor, scripts, and .env in <b>public_html/sam</b>, outside the public folder.')]
story += [step(5, 'Confirm that public contains index.php, install.php, .htaccess, assets, uploads, and other public resources.')]
story += screenshot(*SCREENSHOTS[2]) + screenshot(*SCREENSHOTS[3])

story += [P('4. Create the MySQL database', 'H1x')]
story += [step(1, 'Open Hostinger → Databases → Management → Create a New MySQL Database and Database User.')]
story += [step(2, 'Use a short database name that satisfies Hostinger’s character limit, such as <b>seakumb_att</b>. Hostinger adds the account prefix automatically.')]
story += [step(3, 'Create a dedicated user, such as <b>seakumb_app</b>, and generate a strong password. Save it in a password manager.')]
story += [step(4, 'Record the complete database name, complete username, MySQL hostname, port, and password. The database host is the value provided by Hostinger, not necessarily the phpMyAdmin web address.')]
story += screenshot(*SCREENSHOTS[4])

story += [P('5. Import the existing schema', 'H1x')]
story += [step(1, 'Open phpMyAdmin from the database management page and select the newly created application database.')]
story += [step(2, 'Choose Import and upload the project file <b>database/schema.sql</b>.')]
story += [step(3, 'Run the import and confirm that the expected tables appear, including users, roles, people, attendance, qr_codes, settings, and related tables.')]
story += [step(4, 'Do not drop, truncate, rename, or recreate tables. Do not import the schema over a production database without a backup and compatibility review.')]
story += screenshot(*SCREENSHOTS[5])

story += [P('6. Create the protected .env configuration', 'H1x')]
story += [step(1, 'In <b>public_html/sam</b>, create or edit .env. Do not place it inside public_html/sam/public.')]
story += [step(2, 'Use the following structure with your actual Hostinger values:')]
env_table = Table([[P('APP_NAME="GraphTick Attendance Management System"<br/>APP_URL="https://sam.example.com"<br/>APP_ENV="production"<br/>APP_DEBUG=false<br/>APP_KEY="GENERATE_A_PRIVATE_RANDOM_KEY"<br/><br/>DB_HOST="HOSTINGER_MYSQL_HOST"<br/>DB_PORT="3306"<br/>DB_NAME="ACCOUNT_PREFIX_DATABASE"<br/>DB_USER="ACCOUNT_PREFIX_USER"<br/>DB_PASS="DATABASE_PASSWORD"', 'Smallx')]], colWidths=[170 * mm])
env_table.setStyle(TableStyle([('BACKGROUND',(0,0),(-1,-1),colors.HexColor('#f1f5f9')),('BOX',(0,0),(-1,-1),0.5,colors.HexColor('#cbd5e1')),('LEFTPADDING',(0,0),(-1,-1),8),('RIGHTPADDING',(0,0),(-1,-1),8),('TOPPADDING',(0,0),(-1,-1),8),('BOTTOMPADDING',(0,0),(-1,-1),8)]))
story += [env_table, Spacer(1, 5)]
story += [step(3, 'Save the file and restrict its permissions where Hostinger allows it. Never include the .env file in a public download or screen recording.')]
story += [step(4, 'If a password is exposed in a screenshot, video, chat, or support ticket, rotate it immediately in Hostinger and update .env.')]

story += [P('7. Open the installer and create the first administrator', 'H1x')]
story += [step(1, 'Open the installer at <b>https://YOUR_SUBDOMAIN/install.php</b>.')]
story += [step(2, 'Confirm all requirements show Ready.')]
story += [step(3, 'If the schema is already imported and the users table is empty, the installer displays the first Super Administrator form.')]
story += [step(4, 'Enter the administrator full name, username, email, and a private password of at least eight characters.')]
story += [step(5, 'Submit the form once. The installer creates the account without resetting the existing schema or records.')]
story += screenshot(*SCREENSHOTS[6])
story += [P('<b>After successful setup:</b> close the installer and restrict or remove public access to install.php according to your hosting policy. Do not repeatedly run initialization against a live database.', 'Smallx')]

story += [P('8. Verify the online installation', 'H1x')]
checks = [['Check', 'Expected result'], ['HTTPS URL', 'The subdomain opens with a valid certificate.'], ['Login', 'The Super Administrator can sign in.'], ['Dashboard', 'Statistics and navigation load without database errors.'], ['People/photos', 'People records and uploaded photographs display.'], ['QR', 'Existing or newly generated QR codes display and scan.'], ['Attendance', 'Time In, Time Out, duplicate prevention, and schedules work.'], ['Reports', 'PDF, XLSX, CSV, or available exports work.'], ['Kiosk', 'The public kiosk uses the configured HTTPS domain.'], ['Mobile', 'An authorized phone can reach the same hosted application.']]
t = Table([[P(f'<b>{a}</b>','Smallx'), P(f'<b>{b}</b>','Smallx')] if i == 0 else [P(a,'Smallx'),P(b,'Smallx')] for i,(a,b) in enumerate(checks)], colWidths=[43*mm,127*mm], repeatRows=1)
t.setStyle(TableStyle([('GRID',(0,0),(-1,-1),0.35,colors.HexColor('#cbd5e1')),('BACKGROUND',(0,0),(-1,0),colors.HexColor('#dbeafe')),('VALIGN',(0,0),(-1,-1),'TOP'),('LEFTPADDING',(0,0),(-1,-1),6),('RIGHTPADDING',(0,0),(-1,-1),6)]))
story += [t]

story += [P('9. Public kiosk and mobile access', 'H1x')]
story += [step(1, 'In the application, open the protected kiosk or website settings page as an authorized administrator.')]
story += [step(2, 'Use the generated HTTPS kiosk URL. Do not use localhost or an old private LAN IP for public hosting.')]
story += [step(3, 'Open the kiosk URL on the attendance device and allow camera access when QR scanning is required.')]
story += [step(4, 'For mobile devices, use the same hosted HTTPS application/API endpoint. Never connect a phone directly to MySQL.')]
story += [step(5, 'If the kiosk is hosted remotely, internet access is required for live server confirmation. A local LAN server is a separate deployment mode.')]

story += [P('10. Troubleshooting', 'H1x')]
troubles = [
    ('Database unavailable', 'Verify DB_HOST from Hostinger, the complete DB_NAME and DB_USER prefixes, the database-user password, and user permissions. Do not use the Hostinger account password.'),
    ('Installer shows complete but no account form', 'The application may already have a user, or the database is unavailable. Confirm the database connection first; do not delete .env.'),
    ('404 or blank page', 'Confirm the subdomain document root points to the project public directory and that PHP 8.2+ is selected.'),
    ('Images or QR codes missing', 'Confirm public/assets and public/uploads were uploaded, filenames retain their case, and the application URL uses the correct HTTPS domain.'),
    ('Camera does not open', 'Use HTTPS, grant browser camera permission, and retry from the kiosk page. Camera access is not available on insecure hosted HTTP pages.'),
    ('Old IP redirect appears', 'Remove stale Hostinger redirects and clear browser site data. The hosted URL must not redirect to a private LAN address.'),
]
tt = Table([[P('<b>Problem</b>','Smallx'),P('<b>Action</b>','Smallx')]] + [[P(a,'Smallx'),P(b,'Smallx')] for a,b in troubles], colWidths=[43*mm,127*mm], repeatRows=1)
tt.setStyle(TableStyle([('GRID',(0,0),(-1,-1),0.35,colors.HexColor('#cbd5e1')),('BACKGROUND',(0,0),(-1,0),colors.HexColor('#dbeafe')),('VALIGN',(0,0),(-1,-1),'TOP'),('LEFTPADDING',(0,0),(-1,-1),6),('RIGHTPADDING',(0,0),(-1,-1),6)]))
story += [tt]

story += [P('11. Security, backup, and maintenance', 'H1x')]
story += [step(1, 'Enable HTTPS and keep production debug output disabled.')]
story += [step(2, 'Use strong, unique passwords for administrators and the database user. Rotate any credential that appears in a screenshot or video.')]
story += [step(3, 'Keep .env outside the public directory and never publish database backups, private keys, or repository metadata.')]
story += [step(4, 'Back up both application files and the database before updates. Store backups outside the public web root.')]
story += [step(5, 'Before updates, test login, images, QR scanning, attendance, reports, kiosk access, and mobile connectivity.')]
story += [step(6, 'Do not run destructive migrations or restore an old database over a newer live database without an approved recovery plan.')]
story += [Spacer(1, 10), P('<b>Deployment status:</b> the online workflow shown here was completed successfully for the supplied Hostinger deployment. DNS, hosting-provider settings, certificates, and future backups remain administrator responsibilities.', 'Smallx')]

doc = SimpleDocTemplate(str(OUT), pagesize=A4, rightMargin=18*mm, leftMargin=18*mm, topMargin=16*mm, bottomMargin=19*mm, title='GraphTick Attendance Management System - Online Deployment Guide', author='Seakumb Digital')
doc.build(story, onFirstPage=footer, onLaterPages=footer)
print(OUT)
