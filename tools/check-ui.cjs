const { chromium }=require('playwright-core');
const assert=require('node:assert/strict');
const root=process.argv[2] || 'http://127.0.0.1:18763';
if (!/^http:\/\/(?:127\.0\.0\.1|localhost)(?::\d+)?(?:\/[\w.-]+)*$/.test(root)) throw Error('Use a local Apache URL without a trailing slash');
const data=Object.entries(require('../includes/pages.json')).map(([path,item])=>({...item,path}));
(async()=>{
  const browser=await chromium.launch({executablePath:process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true,args:['--disable-background-networking','--no-first-run']});
  try{
    const context=await browser.newContext({reducedMotion:'reduce'});
    await context.route('**/*',route=>route.request().url().startsWith(root+'/')?route.continue():route.abort());
    let errors=[];
    const page=await context.newPage();
    page.setDefaultTimeout(4500);
    page.on('pageerror',e=>{errors.push(e.message);console.error(e.message)});
    page.on('response',r=>{if(r.status()>=400 && !r.url().includes('get_slots'))errors.push(r.status()+' '+r.url())});
    const go=async(path,width)=>{await page.setViewportSize({width,height:850});await page.goto(root+path,{waitUntil:'domcontentloaded'});};
    const shot=async name=>process.env.CAPTURE_DIR && page.screenshot({path:process.env.CAPTURE_DIR+'/'+name+'.png'});
    for(let width of [390,1440]){
      await go('/',width);
      await page.waitForTimeout(420);
      const navbar=await page.locator('nav.navbar').boundingBox();
      const slider=await page.locator('.home-slider').boundingBox();
      const heading=await page.locator('main h1').boundingBox();
      assert(Math.abs(slider.y-navbar.y-navbar.height)<1,'Slider should follow the main navigation');
      assert(Math.abs(slider.height-width*500/1513)<2,'Slider image should retain its proportions');
      assert(heading.y>=slider.y+slider.height,'Home heading should appear below the slider');
      const tabs=await page.locator('#dsdl1-about-tabs a').evaluateAll(items=>items.map(item=>item.offsetTop));
      assert.equal(new Set(tabs).size,1,'About tabs should fit in a single row');
      await shot('home'+width);
      assert(await page.locator('.home-slider .owl-next').isVisible());
      await page.locator('.home-slider .owl-next').click();
      await page.waitForTimeout(450);
      assert(await page.locator('.home-slider .owl-prev').isVisible());
      await page.locator('#dsdl1-tab-mission').click();
      assert(await page.locator('#dsdl1-content-mission').isVisible());
      await page.evaluate(()=>window.scrollTo(0,0));
      if(width===390) await page.locator('.navbar-toggler').click();
      if(width===1440) await page.locator('#treatmentsDropdown').hover();
      else await page.locator('#treatmentsDropdown').click();
      await page.waitForTimeout(300);
      await shot('nav'+width);
      assert(await page.locator('.treatment-links li').first().isVisible());
      await page.locator('.treatment-links li a').first().click();
      await page.waitForURL(/Rootcanal/);
      await shot('rootcanal'+width);
      console.log('Home, carousel, pill tabs and treatment navigation',width,'pass');
    }
    for(const path of ['/Contact','/appointment','/blogs','/doctor','/gallery','/service','/About']){
      await go(path,390);
      await page.waitForTimeout(160);
      await shot(path.slice(1)+'390');
    }
    for(const width of [320,768,1024,1440]){
      for(const path of ['/Contact','/appointment','/doctor','/gallery','/service','/About','/Rootcanal-Treatment-In-Vizianagaram']){
        await go(path,width);
        const issues=await page.evaluate(()=>{
          const issues=[];
          const box=sel=>document.querySelector(sel)?.getBoundingClientRect();
          for(const el of document.querySelectorAll('main, main *, .footer-grid, .header-row *')){
            const rect=el.getBoundingClientRect();
            if(rect.width && (rect.left< -1 || rect.right>innerWidth+1))issues.push(el.tagName+'.'+el.className);
          }
          if(box('#appointment_date')?.width<170)issues.push('date field too narrow');
          if(innerWidth>=768 && box('.contact-info') && Math.abs(box('.contact-form').height-box('.contact-info').height)>1)issues.push('contact card height');
          const photo=box('.question-grid img');
          if(photo && Math.abs(photo.x+photo.width/2-innerWidth/2)>1)issues.push('off-centre treatment photo');
          return issues;
        });
        assert.deepEqual(issues,[],path+' '+width+' '+issues.join(', '));
      }
    }
    console.log('Page widths, contact cards, appointment date and treatment photos pass');
    await go('/appointment',390);
    await page.route('**/get_slots.php?*',async route=>{
      const day=route.request().url().slice(-2);
      if(day==='01') await new Promise(r=>setTimeout(r,480));
      if(day==='05')return route.fulfill({status:500,body:'bad'});
      return route.fulfill({json:day==='03'?{isHoliday:true,type:'fullday'}:{slots:[{time:'day '+day,available:day==='04'?0:2}]}});
    });
    const day=page.locator('#appointment_date'),slot=page.locator('#time_slot');
    await day.fill('2028-01-01');await day.fill('2028-01-02');
    await page.waitForTimeout(600);assert.equal(await slot.locator('option').last().innerText(),'day 02');
    for(const [val,expected] of [['','valid date'],['2028-01-03','closed'],['2028-01-04','No times'],['2028-01-05','Unable to load']]){
      await day.fill(val);await page.waitForTimeout(150);
      assert((await page.locator('#slot-note').innerText()).includes(expected));
      assert(await slot.isDisabled());assert(await page.locator('form button[type=submit]').isDisabled());
    }
    console.log('Date race, reset, closed, full, error states pass');
    let viewCount=0;
    for(let p of data.filter(x=>x.kind==='article')){
      await go(p.path,320);
      for(let width of [320,390,768,1440]){
        await page.setViewportSize({width,height:850});
        for(let lang of ['en','te']){
          await page.locator(lang==='te'?'#telugu-btn':'#english-btn').evaluate(e=>e.click());
          assert.equal(await page.locator('#title-'+lang).innerText()!== '',true);
          const facts=await page.evaluate(lang=>{
            const ids=['main','full','title'];
            const visible=id=>document.getElementById(id).getClientRects().length!==0;
            const bad=Array.from(document.querySelectorAll('article h1,article p,article img,article a,article h2')).filter(e=>visible('title-'+lang) && e.offsetWidth>0 && (e.getBoundingClientRect().right>window.innerWidth+1||e.getBoundingClientRect().left< -1));
            return [ids.every(i=>visible(i+'-'+lang)&&!visible(i+'-'+(lang==='te'?'en':'te'))),bad.map(e=>e.tagName+' '+e.className)];
          },lang);
          if(!facts[0]||facts[1].length)throw Error(p.id+' '+width+' '+lang+' '+JSON.stringify(facts));
          if(p.id==='B25'||p.id==='B46') await shot(p.id+lang+width);
          viewCount++;
        }
      }
    }
    console.log('Article language and viewport checks',viewCount, 'errors',Array.from(new Set(errors)));
    assert.equal(errors.length,0);
  }finally{await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
