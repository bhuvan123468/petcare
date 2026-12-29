import { cpSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';

mkdirSync('dist', {recursive:true});
for (const dir of ['css','img','webfonts','js']) cpSync(dir,'dist/'+dir,{recursive:true});
for (const file of ['demo.css','demo.js']) cpSync('demo/'+file,'dist/'+file);

// Reuse the public landing page without shipping server code or configuration.
const template = readFileSync('index.php','utf8');
const prices = { basic:1000, standard:2000, premium:3500 };
const html = template.slice(template.indexOf('<!DOCTYPE'))
  .replace('<title> Pet Care </title>','<title>Pawsome Care | Interactive demo</title>')
  .replace('</head>','<link rel="stylesheet" href="demo.css"></head>')
  .replace("<?php require 'nav.php'; ?>", readFileSync('demo/header.html','utf8'))
  .replace(/<\?= PLANS\['(\w+)'\] \?>/g, (_,key)=>prices[key])
  .replaceAll('appointment_form.php?plan=', '#book-')
  .replace(/<div class="home-text">[\s\S]*?<\/div>/,`
    <div class="home-text">
      <strong>INTERACTIVE DEMO</strong>
      <h1>We provide the best care for your pets</h1>
      <p>Choose a demo account to book a visit and explore the customer, staff and admin views. Use sample details only. Changes stay in this tab.</p>
      <div class="home-actions">
        <a class="btn" href="#book-standard">Book a visit</a>
        <a class="btn" href="#visits">View appointments</a>
      </div>
    </div>`)
  .replace(/<section class="fun-fact">[\s\S]*?<\/section>/,'')
  .replace('action="feedback.php" method="POST"','method="dialog"')
  .replace('<?php token(); notice(); ?>','<p role="status">Demo only. Messages are never sent.</p>')
  .replace('Send Message','Preview submission')
  .replace('</body>', '<script src="js/script.js"></script><script src="demo.js"></script></body>');
if (/<\?|\.php|undefined/.test(html)) throw Error('Unexpected server markup');
writeFileSync('dist/index.html',html);
