"""Builds the eight concept demo sites in damian-kules/demo/<key>.html.

Each one is a fictional business (clearly marked as a concept by the bar at the top) with a working menu,
live opening hours and a booking form that checks the input and confirms without sending anything.
Shared layout and behaviour: demo/demo.css and demo/demo.js. Fonts are served from demo/fonts.

    python3 tools/build_demos.py [path to node_modules/@fontsource]
"""
import html, json, os, shutil, sys

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
from demo_i18n import table  # noqa: E402  Polish and Lithuanian texts

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, 'damian-kules', 'demo')
FS = sys.argv[1] if len(sys.argv) > 1 else None
E = html.escape
# the Call and Write buttons of every demo reach Damian himself (same as config.php), so a visitor who tries
# them gets a real answer; the businesses and their addresses stay fictional
DK_PHONE = '+370 600 686 22'
DK_EMAIL = 'damiankules7@gmail.com'


LATIN = ('U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,'
         'U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD')
# the Polish and Lithuanian letters (ą ę ė į ł ś ų ū ž ...) live in the latin-ext files; the browser fetches them only on pages that use them
LATIN_EXT = ('U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,'
             'U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF')


def font_css(fonts):
    """fonts: [(family, package, [(weight, style), ...])] -> @font-face rules; copies the files when a source is given."""
    out = []
    for fam, pkg, faces in fonts:
        for w, s in faces:
            for sub, rng in (('latin-ext', LATIN_EXT), ('latin', LATIN)):
                fn = f'{pkg}-{sub}-{w}-{s}.woff2'
                if FS:
                    os.makedirs(os.path.join(OUT, 'fonts'), exist_ok=True)
                    shutil.copy(os.path.join(FS, pkg, 'files', fn), os.path.join(OUT, 'fonts', fn))
                assert os.path.exists(os.path.join(OUT, 'fonts', fn)), fn
                out.append(f"@font-face{{font-family:'{fam}';font-style:{s};font-weight:{w};font-display:swap;"
                           f"src:url(fonts/{fn}) format('woff2');unicode-range:{rng}}}")
    return '\n'.join(out)


def offer(d):
    tabs, panels = [], []
    for i, (name, items) in enumerate(d['offer']):
        pid = f'p{i}'
        tabs.append(f'<button class="tab" role="tab" aria-selected="{"true" if i == 0 else "false"}" aria-controls="{pid}">{E(name)}</button>')
        rows = ''.join(f'<div class="it"><div><h3>{E(n)}</h3><p>{E(t)}</p></div><b>{E(p)}</b></div>' for n, t, p in items)
        panels.append(f'<div class="list" id="{pid}" role="tabpanel"{"" if i == 0 else " hidden"}>{rows}</div>')
    k, h = d['offer_head']
    return f'''<section class="sec" id="offer"><div class="w">
<div class="head rv"><div><p class="kick">{k}</p><h2 class="h2">{h}</h2></div><div class="tabs" role="tablist">{''.join(tabs)}</div></div>
{''.join(panels)}</div></section>'''


def facts(d):
    cards = ''.join(f'<div class="fact rv"><b>{E(b)}</b><h3>{E(h)}</h3><p>{E(p)}</p></div>' for b, h, p in d['facts'])
    return f'<section class="sec" style="padding-top:0"><div class="w facts">{cards}</div></section>'


def booking(d):
    b = d['book']
    parts = []
    for k, label, vals in b.get('groups', []):
        chips = ''.join(f'<button type="button" class="chip" aria-pressed="false" data-v="{E(v)}">{E(v)}</button>' for v in vals)
        parts.append(f'<span class="bl">{E(label)}</span><div class="chips" data-k="{k}">{chips}</div>')
    if b.get('plate'):
        parts.append('<span class="bl">Plate number</span><label class="plate"><b>EU</b><input name="plate" required data-n="plate number" maxlength="9" placeholder="ABC 123" autocomplete="off"></label>')
    if b.get('days', True):
        parts.append('<span class="bl">Day</span><div class="chips days" data-k="day"></div>')
        parts.append(f'<span class="bl">{E(b.get("time_label", "Time"))}</span><div class="chips" data-k="time"></div>')
    parts.append('<span class="bl">Your details</span><div class="two"><input class="fi" name="name" required data-n="name" placeholder="Name" autocomplete="name">'
                 + ('<input class="fi" name="email" type="email" required data-n="e-mail" placeholder="E-mail" autocomplete="email">' if b.get('email') else
                    '<input class="fi" name="phone" type="tel" required data-n="phone" placeholder="Phone" autocomplete="tel" pattern="[0-9 +\\-\\(\\)]{6,}">') + '</div>')
    if b.get('message'):
        parts.append(f'<textarea class="fi" name="msg" style="margin-top:10px" placeholder="{E(b["message"])}"></textarea>')
    k, h, lead = b['head']
    return f'''<section class="sec" id="book"><div class="w book">
<div class="side rv"><p class="kick">{k}</p><h2 class="h2">{h}</h2><p class="lead">{lead}</p></div>
<div class="bw rv"><form novalidate>{''.join(parts)}<button class="btn go" type="submit">{E(b['button'])} →</button><p class="err" aria-live="polite"></p></form>
<div class="done" aria-live="polite"><div class="tick">✓</div><h3></h3><p class="sum"></p><p>{E(b['done'])}</p><p class="note">This is a concept site, so nothing was booked or sent.</p><br><button type="button">Start again</button></div></div>
</div></section>'''


def visit(d):
    rows = ''.join(f'<div><span>{dn}</span><span>{h.replace("-", " – ") if h else "Closed"}</span></div>'
                   for dn, h in zip(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'], d['hours']))
    if d['hours'] == ['00:00-24:00'] * 7:
        rows = ''.join(f'<div><span>{dn}</span><span>Open 24 hours</span></div>' for dn in ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'])
    k, h = d['visit_head']
    return f'''<section class="sec" id="visit" style="padding-top:clamp(40px,6vw,80px)"><div class="w visit">
<div class="rv"><p class="kick">{k}</p><h2 class="h2">{h}</h2><span class="now"><i></i><span>Open now</span></span><div class="hrs">{rows}</div></div>
<div class="where rv"><div class="map"><div class="pin"><span>{E(d['name'])}</span><i></i></div></div>
<div class="ct"><a href="tel:{d['phone'].replace(' ', '')}"><small>Call</small><b>{d['phone']}</b></a><a href="mailto:{d['email']}"><small>Write</small><b>{d['email']}</b></a></div>
<div class="ct" style="grid-template-columns:1fr"><a href="#visit"><small>Address</small><b>{E(d['address'])}</b></a></div></div>
</div></section>'''


def page(key, d):
    names = {'svc': d['book'].get('svc_name', 'a service'), 'barber': 'a barber', 'day': 'a day', 'time': 'a time', 'guests': 'number of guests',
             'type': 'a project type', 'size': 'a size', 'when': 'a start'}
    cfg = {'id': key, 'hours': [h or None for h in d['hours']], 'slots': d['book'].get('slots', []), 'need': d['book']['need'],
           'names': names, 'sum': d['book']['sum'], 'doneTitle': d['book'].get('done_title', 'Thank you')}
    links = ''.join(f'<a href="{h}">{E(n)}</a>' for n, h in d['links'])
    return f'''<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{E(d['name'])}: concept website by Damian Kules</title>
<meta name="description" content="{E(d['desc'])} A concept site for a fictional business, designed and built by Damian Kules.">
<meta name="robots" content="noindex">
<meta name="theme-color" content="{d['vars']['bg']}">
<link rel="icon" href="../favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="demo.css">
<style>
{font_css(d['fonts'])}
:root{{{';'.join(f'--{k}:{v}' for k, v in d['vars'].items())}}}
{d['css']}
</style>
</head>
<body>
<div class="cbar"><a class="cb-back" href="../"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3L5 8l5 5"/></svg><span>Back to portfolio</span></a><span class="cb-t"><i></i><b>Concept</b><span>· a fictional business, a sample design by Damian Kules</span></span><a class="cb-go" href="../#contact"><span>I want a site like this</span><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l6-6M4 3h5v5"/></svg></a></div>
<header class="nav"><a class="lg" href="#">{d['logo']}</a><nav class="ln">{links}</nav><a class="btn cta" href="#book">{E(d['cta'])}</a></header>
<main>
{d['hero']}
{offer(d)}
{facts(d)}
{booking(d)}
{visit(d)}
</main>
<footer class="foot"><div class="w"><span class="lg">{d['logo']}</span><span>© <span data-year>2026</span> {E(d['name'])} · {E(d['address'])}</span><span>Concept site · design and code: Damian Kules</span></div></footer>
<script type="application/json" id="cfg">{json.dumps(cfg)}</script>
<script type="application/json" id="i18n">{json.dumps(table(key), ensure_ascii=False).replace("</", "<\\/")}</script>
<script src="demo.js" defer></script>
</body>
</html>
'''


D = {}

# ---------------------------------------------------------------- 1. café
D['cafe'] = dict(
    name='mila. café', desc='A neighbourhood café with breakfast until 1 pm, fresh baking and its own roastery.',
    fonts=[('Fraunces', 'fraunces', [(300, 'normal'), (400, 'normal'), (500, 'normal'), (400, 'italic'), (500, 'italic')]),
           ('Inter Tight', 'inter-tight', [(400, 'normal'), (500, 'normal'), (600, 'normal')])],
    vars=dict(bg='#EFE6D8', fg='#2B1A12', mut='#6E5446', ac='#C2562B', acf='#fff', card='#F6EFE5', line='rgba(43,26,18,.14)',
              fd='Fraunces,Georgia,serif', fb='"Inter Tight",system-ui,sans-serif', dw='400', dt='none', ds='-.03em', de='italic', r='99px', rl='26px'),
    logo='mila<b>.</b>', links=[('Menu', '#offer'), ('Book a table', '#book'), ('Visit', '#visit')], cta='Book a table',
    css='''.lg{font-family:Fraunces;font-style:italic;font-size:32px;font-weight:500;letter-spacing:-.02em;line-height:1}.lg b{color:var(--ac)}
.hero{display:grid;grid-template-columns:1.2fr 1fr;gap:clamp(28px,5vw,64px);align-items:end;padding-top:clamp(10px,2vw,24px)}
.hero h1{font-family:Fraunces;font-weight:300;font-size:clamp(3.1rem,8vw,7.2rem);line-height:.93;letter-spacing:-.045em}
.hero h1 em{font-weight:400;color:var(--ac)}
.hsub{display:flex;gap:28px;margin-top:clamp(26px,4vw,44px);align-items:flex-end;flex-wrap:wrap;padding-bottom:clamp(20px,4vw,60px)}
.hsub p{max-width:330px;font-size:1.1rem;color:var(--mut)}
.ph{position:relative}
.ph .im{height:clamp(420px,46vw,620px);border-radius:320px 320px 26px 26px;overflow:hidden}
.ph img{width:100%;height:100%;object-fit:cover;filter:saturate(1.1) contrast(1.05)}
.stk{position:absolute;left:-54px;bottom:80px;width:146px;height:146px;border-radius:50%;background:var(--ac);color:#fff;display:grid;place-items:center;font-family:Fraunces;font-style:italic;font-size:22px;text-align:center;line-height:1.05;animation:spin 18s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.mq{overflow:hidden;background:var(--fg);color:var(--bg);margin-top:clamp(40px,6vw,72px);padding:20px 0;font-family:Fraunces;font-style:italic;font-size:clamp(1.4rem,2.4vw,2rem);white-space:nowrap}
.mq div{display:inline-block;animation:mq 34s linear infinite}.mq span{margin:0 24px}.mq b{color:#E0894F;font-style:normal}
@keyframes mq{to{transform:translateX(-50%)}}
@media (max-width:820px){.hero{grid-template-columns:1fr}.stk{left:auto;right:16px;bottom:-40px;width:116px;height:116px;font-size:18px}.ph .im{height:440px}}''',
    hero='''<section class="w hero"><div class="rv in"><h1>Slow coffee, <em>warm</em> bread &amp; good mornings.</h1>
<div class="hsub"><p>Breakfast until 1 pm, cakes baked every morning and beans we roast ourselves, two streets from the old town square.</p><a class="btn" href="#offer">See the menu →</a></div></div>
<div class="ph"><div class="im"><img src="img/cafe.webp" alt="Two flat whites on a wooden table" width="800" height="1100"></div><div class="stk">since<br>2019</div></div></section>
<div class="mq" aria-hidden="true"><div><span>Flat white</span><b>✦</b><span>Cardamom bun</span><b>✦</b><span>Filter of the week</span><b>✦</b><span>Shakshuka</span><b>✦</b><span>Basque cheesecake</span><b>✦</b><span>Oat cortado</span><b>✦</b><span>Flat white</span><b>✦</b><span>Cardamom bun</span><b>✦</b><span>Filter of the week</span><b>✦</b><span>Shakshuka</span><b>✦</b><span>Basque cheesecake</span><b>✦</b><span>Oat cortado</span><b>✦</b></div></div>''',
    offer_head=('The menu', 'Made here, <em>every</em> morning.'),
    offer=[('Coffee', [('Flat white', 'double ristretto, whole or oat milk', '€3.80'), ('Filter of the week', 'single origin, brewed by hand', '€4.20'),
                       ('Oat cortado', 'equal parts espresso and oat', '€3.50'), ('Iced latte', 'cold milk, house syrup on request', '€4.40'),
                       ('Espresso tonic', 'citrus tonic, orange peel', '€4.60'), ('Hot chocolate', '70% cocoa, steamed milk', '€4.00')]),
           ('Breakfast', [('Shakshuka', 'baked eggs, peppers, feta, sourdough', '€11'), ('Granola bowl', 'yoghurt, roasted fruit, honey', '€8'),
                          ('Eggs Benedict', 'ham or spinach, hollandaise', '€12'), ('Avocado toast', 'chilli, lime, poached egg', '€10'),
                          ('French toast', 'brioche, berries, mascarpone', '€9'), ('Kids plate', 'egg, toast, fruit', '€6')]),
           ('Baking', [('Cardamom bun', 'from 8 am, until they run out', '€3.20'), ('Basque cheesecake', 'burnt top, creamy middle', '€5.50'),
                       ('Sourdough loaf', 'to take home, ready at 10 am', '€6'), ('Almond croissant', 'twice baked', '€3.80')])],
    facts=[('07:30', 'Open early', 'Coffee to go from half past seven on weekdays.'), ('3 km', 'From our roastery', 'Beans roasted on Mondays, three kilometres away.'),
           ('0', 'Plastic cups', 'Bring your own cup, or borrow one of ours.')],
    book=dict(head=('Book a table', 'Your table, <em>ready</em> when you are.', 'Tables for breakfast can be booked up to a week ahead. Walk-ins are always welcome too.'),
              groups=[('guests', 'Guests', ['1', '2', '3', '4', '5', '6'])], slots=['08:00', '08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '12:00', '12:30'],
              need=['guests', 'day', 'time'], sum=['guests', 'day', 'time'], button='Book a table', done='We will keep the table for 15 minutes.'),
    hours=['07:30-18:00', '07:30-18:00', '07:30-18:00', '07:30-18:00', '07:30-19:00', '08:30-19:00', '09:00-16:00'],
    visit_head=('Find us', 'Two streets from <em>the square.</em>'), address='Linden Street 12, Old Town', phone=DK_PHONE, email=DK_EMAIL)

# ---------------------------------------------------------------- 2. barber
D['barber'] = dict(
    name='North/Cut', desc='A barber shop for haircuts, fades and beard trims, with online booking.',
    fonts=[('Anton', 'anton', [(400, 'normal')]), ('Inter', 'inter', [(400, 'normal'), (500, 'normal'), (600, 'normal'), (700, 'normal')])],
    vars=dict(bg='#0A0A0A', fg='#F2EFE9', mut='#9E9A93', ac='#E63B2E', acf='#fff', card='#141414', line='rgba(242,239,233,.15)',
              fd='Anton,Impact,sans-serif', fb='Inter,system-ui,sans-serif', dw='400', dt='uppercase', ds='.005em', de='normal', r='0px', rl='0px'),
    logo='NORTH<b>/</b>CUT', links=[('Services', '#offer'), ('Book', '#book'), ('Visit', '#visit')], cta='Book now',
    css='''.nav{text-transform:uppercase;letter-spacing:.14em;font-size:13px;font-weight:600}
.lg{font-family:Anton;font-size:30px;letter-spacing:.02em}.lg b{color:var(--ac)}
.nav .cta{background:transparent;color:var(--fg);box-shadow:inset 0 0 0 1.5px var(--fg)}
.hero{position:relative;min-height:min(820px,calc(100svh - 110px));display:flex;flex-direction:column;justify-content:space-between;padding-bottom:clamp(28px,4vw,48px)}
.hph{position:absolute;right:0;top:-100px;bottom:0;width:48%;z-index:-1}
.hph img{width:100%;height:100%;object-fit:cover;filter:grayscale(1) contrast(1.35) brightness(.8)}
.hph:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,#0A0A0A 0%,rgba(10,10,10,0) 50%),linear-gradient(0deg,#0A0A0A 0%,rgba(10,10,10,0) 30%)}
.hero h1{font-family:Anton;font-weight:400;text-transform:uppercase;font-size:clamp(4.2rem,13vw,11.8rem);line-height:.86;padding-top:clamp(20px,4vw,40px)}
.hero h1 .o{color:transparent;-webkit-text-stroke:2px var(--fg)}.hero h1 .r{color:var(--ac)}
.hrow{display:flex;align-items:flex-end;gap:clamp(24px,4vw,48px);flex-wrap:wrap;margin-top:32px}
.card{background:var(--fg);color:#0A0A0A;padding:22px 24px;width:min(100%,470px)}
.card h4{font-size:12.5px;letter-spacing:.14em;text-transform:uppercase;display:flex;justify-content:space-between}
.card .chips{margin-top:14px}.card .chip{box-shadow:inset 0 0 0 1.5px #0A0A0A;color:#0A0A0A;min-width:72px}
.card .chip:disabled{opacity:.25}
.pr{font-size:15px;line-height:2.1;color:var(--mut)}.pr b{color:var(--fg);font-weight:600;display:inline-block;width:170px}
@media (max-width:820px){.hph{position:relative;top:auto;width:auto;height:58vw;margin:0 calc(-1*clamp(20px,4vw,56px));order:-1}.hph:after{background:linear-gradient(0deg,#0A0A0A 0%,rgba(10,10,10,0) 60%)}.hero{min-height:0}.hero h1{margin-top:-18vw;position:relative}}''',
    hero='''<section class="w hero"><div class="hph"><img src="img/barber.webp" alt="A barber shaping a client's beard" width="860" height="1200"></div>
<h1>Sharp cuts.<br><span class="o">No small</span><br>talk<span class="r">.</span></h1>
<div class="hrow"><div class="card"><h4><span>Next free times</span><span data-slots-day>Today</span></h4><div class="chips" data-slots></div></div>
<div class="pr"><b>Haircut</b>€22<br><b>Skin fade</b>€26<br><b>Beard &amp; towel</b>€18</div></div></section>''',
    offer_head=('Services', 'Cuts, fades <em>and</em> beards.'),
    offer=[('Hair', [('Haircut', 'consultation, wash, cut and style', '€22'), ('Skin fade', 'foil shaver, sharp line-up', '€26'),
                     ('Buzz cut', 'one length all over', '€14'), ('Long hair', 'scissor cut, over 10 cm', '€28'),
                     ('Kids cut', 'under 12', '€15'), ('Wash & style', 'for an evening out', '€12')]),
           ('Beard', [('Beard & towel', 'trim, hot towel, oil', '€18'), ('Royal shave', 'straight razor, two hot towels', '€24'),
                      ('Beard shape-up', 'outline only', '€10'), ('Cut + beard', 'the full hour', '€36')])],
    facts=[('45′', 'Per haircut', 'No rushing: every appointment has time for a proper finish.'), ('4', 'Chairs', 'Four barbers, so there is usually a slot today.'),
           ('€0', 'To cancel', 'Plans changed? Cancel up to two hours before, free.')],
    book=dict(head=('Book online', 'Pick a chair, <em>skip</em> the queue.', 'Choose the service and a free time. You will get a reminder the day before.'),
              groups=[('svc', 'Service', ['Haircut', 'Skin fade', 'Beard & towel', 'Cut + beard']), ('barber', 'Barber', ['Any', 'Marek', 'Leo', 'Tom'])],
              slots=['10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00'],
              need=['svc', 'day', 'time'], sum=['svc', 'barber', 'day', 'time'], button='Book the chair', done='See you soon. Arrive five minutes early.'),
    hours=['10:00-20:00', '10:00-20:00', '10:00-20:00', '10:00-20:00', '10:00-20:00', '09:00-16:00', ''],
    visit_head=('Visit', 'Corner of <em>Mill</em> Street.'), address='Mill Street 4, Riverside', phone=DK_PHONE, email=DK_EMAIL)

# ---------------------------------------------------------------- 3. restaurant
D['restaurant'] = dict(
    name='Osteria Luce', desc='A small Italian kitchen with fourteen tables and a menu that changes every week.',
    fonts=[('Playfair Display', 'playfair-display', [(400, 'normal'), (500, 'normal'), (400, 'italic')]), ('Jost', 'jost', [(400, 'normal'), (500, 'normal')])],
    vars=dict(bg='#10251C', fg='#EADFC8', mut='#B0A78F', ac='#C9A86A', acf='#10251C', card='#132C21', line='rgba(201,168,106,.26)',
              fd='"Playfair Display",Georgia,serif', fb='Jost,system-ui,sans-serif', dw='400', dt='none', ds='-.015em', de='italic', r='0px', rl='0px'),
    logo='Osteria Luce', links=[('Menu', '#offer'), ('Reserve', '#book'), ('Visit', '#visit')], cta='Reserve a table',
    css='''.nav{text-transform:uppercase;letter-spacing:.18em;font-size:13px}
.lg{font-family:"Playfair Display";font-style:italic;font-size:28px;letter-spacing:0;text-transform:none;color:var(--ac)}
.nav .cta{background:transparent;color:var(--ac);box-shadow:inset 0 0 0 1px var(--ac)}
.hero{display:grid;grid-template-columns:1fr minmax(260px,400px) 1fr;gap:clamp(28px,4vw,56px);align-items:center;padding-top:clamp(16px,3vw,32px)}
.hero h1{font-family:"Playfair Display";font-weight:400;font-size:clamp(3rem,6.4vw,6rem);line-height:.96;letter-spacing:-.02em}.hero h1 em{color:var(--ac)}
.hero .l p{margin-top:26px;font-size:1.1rem;color:var(--mut);max-width:340px}
.arch{height:clamp(440px,42vw,580px);border-radius:220px 220px 0 0;border:1px solid var(--ac);padding:10px}
.arch img{width:100%;height:100%;object-fit:cover;border-radius:210px 210px 0 0}
.wk h5{font-size:12.5px;letter-spacing:.2em;text-transform:uppercase;color:var(--ac);margin-bottom:12px;font-weight:500}
.wk div{display:flex;justify-content:space-between;gap:12px;border-bottom:1px solid var(--line);padding:14px 0;font-family:"Playfair Display";font-size:1.22rem;line-height:1.2}
.wk small{display:block;font-family:Jost;font-size:.88rem;color:var(--mut);margin-top:3px}.wk b{font-weight:400;color:var(--ac)}
.bar{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:clamp(36px,5vw,56px);padding-top:22px;border-top:1px solid var(--line);font-size:13px;letter-spacing:.16em;text-transform:uppercase;color:var(--mut)}
@media (max-width:980px){.hero{grid-template-columns:1fr 1fr}.hero .l{grid-column:1/-1}}
@media (max-width:640px){.hero{grid-template-columns:1fr}.arch{height:460px}}
@media (max-width:820px){.lg{font-size:24px;white-space:nowrap}.nav .cta{letter-spacing:.08em}}''',
    hero='''<section class="w"><div class="hero"><div class="l rv in"><h1>Pasta made at <em>noon,</em> served by candlelight.</h1><p>A small Italian kitchen with fourteen tables, a short menu that changes every week and wine from family vineyards.</p></div>
<div class="arch"><img src="img/restaurant.webp" alt="Dinner plates and wine glasses on a restaurant table" width="560" height="800"></div>
<div class="wk"><h5>This week</h5><div><span>Tagliatelle al ragù<small>slow beef, parmigiano 24 m.</small></span><b>16</b></div><div><span>Risotto ai funghi<small>porcini, thyme, butter</small></span><b>18</b></div><div><span>Branzino al forno<small>lemon, capers, potatoes</small></span><b>24</b></div><div><span>Tiramisù della casa<small>mascarpone, espresso</small></span><b>8</b></div></div></div>
<div class="bar"><span>Via Lanterna 9, old harbour</span><span>Tue – Sun · 17:00 – 23:00</span><span>Fourteen tables</span></div></section>''',
    offer_head=('The menu', 'Short, seasonal, <em>made</em> by hand.'),
    offer=[('Antipasti', [('Burrata', 'roasted tomatoes, basil oil', '12'), ('Vitello tonnato', 'veal, tuna sauce, capers', '14'),
                          ('Arancini', 'saffron, mozzarella, three pieces', '9'), ('Focaccia', 'rosemary, sea salt, olive oil', '5')]),
           ('Primi', [('Tagliatelle al ragù', 'slow beef, parmigiano 24 m.', '16'), ('Cacio e pepe', 'tonnarelli, pecorino, black pepper', '14'),
                      ('Risotto ai funghi', 'porcini, thyme, butter', '18'), ('Ravioli di zucca', 'pumpkin, sage butter, amaretti', '17')]),
           ('Secondi', [('Branzino al forno', 'lemon, capers, potatoes', '24'), ('Saltimbocca', 'veal, prosciutto, sage', '23'),
                        ('Melanzane', 'aubergine parmigiana', '17'), ('Bistecca', 'for two, rosemary potatoes', '58')]),
           ('Dolci', [('Tiramisù della casa', 'mascarpone, espresso', '8'), ('Panna cotta', 'vanilla, berries', '7'),
                      ('Affogato', 'gelato, espresso', '6'), ('Cantucci & vin santo', 'to share', '9')])],
    facts=[('14', 'Tables', 'Small on purpose, so every plate leaves the kitchen hot.'), ('Weekly', 'New menu', 'The menu follows the market, so it changes every Tuesday.'),
           ('40', 'Wines', 'From small family vineyards, most by the glass.')],
    book=dict(head=('Reservations', 'A table for <em>tonight?</em>', 'We hold tables for 15 minutes. For groups of more than eight, write to us.'),
              groups=[('guests', 'Guests', ['1', '2', '3', '4', '5', '6', '7', '8'])],
              slots=['17:00', '17:30', '18:00', '18:30', '19:00', '19:30', '20:00', '20:30', '21:00', '21:30'],
              need=['guests', 'day', 'time'], sum=['guests', 'day', 'time'], button='Reserve', message='Allergies or a special occasion? (optional)',
              done_title='Grazie', done='Your table will be waiting.'),
    hours=['', '17:00-23:00', '17:00-23:00', '17:00-23:00', '17:00-23:30', '17:00-23:30', '13:00-22:00'],
    visit_head=('Find us', 'By the <em>old</em> harbour.'), address='Via Lanterna 9, old harbour', phone=DK_PHONE, email=DK_EMAIL)

# ---------------------------------------------------------------- 4. beauty salon
D['salon'] = dict(
    name='Sól studio', desc='A quiet beauty studio for skin, lashes and brows, with online booking.',
    fonts=[('DM Serif Display', 'dm-serif-display', [(400, 'normal'), (400, 'italic')]), ('Manrope', 'manrope', [(400, 'normal'), (500, 'normal'), (600, 'normal'), (700, 'normal')])],
    vars=dict(bg='#F4DED6', fg='#4E1A26', mut='#7A4652', ac='#9E3550', acf='#fff', card='#F8E9E3', line='rgba(78,26,38,.16)',
              fd='"DM Serif Display",Georgia,serif', fb='Manrope,system-ui,sans-serif', dw='400', dt='none', ds='-.02em', de='italic', r='99px', rl='28px'),
    logo='Sól studio', links=[('Treatments', '#offer'), ('Book', '#book'), ('Visit', '#visit')], cta='Book online',
    css='''.lg{font-weight:700;font-size:18px}.nav{font-weight:500}.nav .cta{background:var(--fg)}
.hero{position:relative}
.wm{font-family:"DM Serif Display";font-size:clamp(9rem,30vw,22rem);line-height:.8;letter-spacing:-.045em;margin-left:-.04em}
.wm i{font-style:italic;color:var(--ac)}
.hph{position:absolute;right:clamp(20px,9vw,140px);top:clamp(10px,4vw,60px);width:clamp(170px,22vw,300px);aspect-ratio:1;border-radius:50%;overflow:hidden;border:10px solid var(--bg);box-shadow:0 30px 60px -30px rgba(78,26,38,.55)}
.hph img{width:100%;height:100%;object-fit:cover}
.hrow{display:grid;grid-template-columns:1fr 1.2fr;gap:clamp(30px,6vw,80px);margin-top:clamp(28px,4vw,48px)}
.hrow p{font-size:1.15rem;max-width:420px;color:var(--mut)}
.hrow .btn{margin-top:24px}
.pl div{display:flex;justify-content:space-between;padding:15px 0;border-top:1px solid var(--line);font-size:1.05rem}
.pl span{font-family:"DM Serif Display";font-size:1.5rem}.pl b{font-weight:600}
@media (max-width:760px){.hrow{grid-template-columns:1fr}.hph{position:relative;top:auto;right:auto;width:100%;aspect-ratio:16/11;border-radius:28px;border:0;margin-top:18px}}''',
    hero='''<section class="w hero"><div class="wm">S<i>ó</i>l.</div><div class="hph"><img src="img/salon.webp" alt="A woman with long wavy hair against a pink wall" width="600" height="600"></div>
<div class="hrow"><div><p>Quiet treatments for skin, lashes and brows in a small studio with only two chairs. No rush, no upselling.</p><a class="btn" href="#offer">Choose a treatment →</a></div>
<div class="pl"><div><span>Lash lift &amp; tint</span><b>€45</b></div><div><span>Brow lamination</span><b>€38</b></div><div><span>Hydra facial</span><b>€70</b></div></div></div></section>''',
    offer_head=('Treatments', 'Time for <em>yourself.</em>'),
    offer=[('Lashes & brows', [('Lash lift & tint', '60 min, lasts six to eight weeks', '€45'), ('Brow lamination', '45 min, with shaping and tint', '€38'),
                               ('Brow shape & tint', '30 min', '€22'), ('Lash tint', '20 min', '€15')]),
           ('Skin', [('Hydra facial', '60 min, cleanse, peel and hydrate', '€70'), ('Calming facial', '45 min, for sensitive skin', '€55'),
                     ('LED therapy', '30 min, add to any facial', '€20'), ('Skin consultation', '20 min, free with a booking', '€0')]),
           ('Hands', [('Gel manicure', '60 min', '€32'), ('Classic manicure', '40 min', '€24'), ('Paraffin hand mask', '20 min', '€12')])],
    facts=[('2', 'Chairs only', 'A small studio, so it stays quiet and unhurried.'), ('100%', 'Vegan products', 'Every product we use is cruelty-free.'),
           ('Gift', 'Cards', 'Any treatment or amount, sent by e-mail the same day.')],
    book=dict(head=('Book online', 'Choose a time <em>that</em> suits you.', 'Pick a treatment and a free time. You will get a reminder the evening before.'),
              groups=[('svc', 'Treatment', ['Lash lift & tint', 'Brow lamination', 'Hydra facial', 'Gel manicure'])],
              slots=['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'], svc_name='a treatment',
              need=['svc', 'day', 'time'], sum=['svc', 'day', 'time'], button='Book the treatment', done='We look forward to seeing you.'),
    hours=['', '09:00-19:00', '09:00-19:00', '09:00-19:00', '09:00-19:00', '09:00-15:00', ''],
    visit_head=('Visit', 'A small door, <em>a calm</em> room.'), address='Garden Lane 3, first floor', phone=DK_PHONE, email=DK_EMAIL)

# ---------------------------------------------------------------- 5. gym
D['gym'] = dict(
    name='Ironhouse', desc='A 24/7 gym with strength floor, classes and coaching.',
    fonts=[('Archivo Black', 'archivo-black', [(400, 'normal')]), ('Archivo', 'archivo', [(400, 'normal'), (500, 'normal'), (600, 'normal'), (700, 'normal')])],
    vars=dict(bg='#0B0B0C', fg='#F3F3EE', mut='#8F8F89', ac='#C6FF3D', acf='#0B0B0C', card='#151517', line='#2A2A2D',
              fd='"Archivo Black",Impact,sans-serif', fb='Archivo,system-ui,sans-serif', dw='400', dt='uppercase', ds='-.035em', de='normal', r='6px', rl='14px'),
    logo='IRON<b>HOUSE</b>', links=[('Classes', '#offer'), ('Book', '#book'), ('Visit', '#visit')], cta='Join for €1',
    css='''.nav{font-weight:600;font-size:14px;text-transform:uppercase;letter-spacing:.08em}
.lg{font-family:"Archivo Black";font-size:24px;letter-spacing:-.02em}.lg b{color:var(--ac)}
body{position:relative}
.fx{position:absolute;left:0;right:0;top:0;height:1200px;overflow:hidden;pointer-events:none;z-index:-1}
.glow{position:absolute;right:-180px;top:-140px;width:min(760px,90vw);aspect-ratio:1;border-radius:50%;background:radial-gradient(circle,#C6FF3D 0%,rgba(198,255,61,.33) 35%,rgba(198,255,61,0) 68%);filter:blur(10px);pointer-events:none;z-index:-1}
.str{position:absolute;right:6%;top:150px;width:min(520px,60vw);height:600px;background:repeating-linear-gradient(-55deg,rgba(243,243,238,.08) 0 2px,transparent 2px 22px);clip-path:polygon(20% 0,100% 0,80% 100%,0 100%);pointer-events:none;z-index:-1}
.hero h1{font-family:"Archivo Black";font-size:clamp(2.6rem,13vw,12.4rem);line-height:.84;letter-spacing:-.05em;text-transform:uppercase;padding-top:clamp(16px,3vw,30px)}
.hero h1 .o{color:transparent;-webkit-text-stroke:2px var(--fg)}.hero h1 .l{color:var(--ac)}
.hrow{display:flex;justify-content:space-between;align-items:flex-end;gap:32px;flex-wrap:wrap;margin-top:clamp(30px,5vw,56px)}
.st{display:flex;flex-wrap:wrap;gap:clamp(20px,5vw,64px)}
.st b{display:block;font-family:"Archivo Black";font-size:clamp(2.4rem,4.4vw,3.6rem);letter-spacing:-.04em;line-height:1.1}.st span{font-size:13px;text-transform:uppercase;letter-spacing:.1em;color:var(--mut)}
.cl{width:min(100%,400px);background:var(--card);border:1px solid var(--line);border-radius:14px;padding:18px 22px}
.cl h4{font-size:12.5px;text-transform:uppercase;letter-spacing:.12em;color:var(--mut);margin-bottom:8px}
.cl div{display:flex;justify-content:space-between;padding:11px 0;border-top:1px solid var(--line);font-weight:600}.cl em{font-style:normal;color:var(--ac)}''',
    hero='''<div class="fx"><div class="glow"></div><div class="str"></div></div>
<section class="w hero"><h1>Train<br><span class="o">harder</span><br>here<span class="l">.</span></h1>
<div class="hrow"><div class="st"><div><b>24/7</b><span>open</span></div><div><b>1200</b><span>m² of floor</span></div><div><b>40+</b><span>classes a week</span></div></div>
<div class="cl"><h4>Today</h4><div><span>07:00 · Hyrox</span><em>4 spots</em></div><div><span>12:15 · Mobility</span><em>9 spots</em></div><div><span>18:30 · Strength</span><em>2 spots</em></div></div></div></section>''',
    offer_head=('Membership', 'Pick a plan. <em>Start</em> today.'),
    offer=[('Plans', [('Open gym', 'all hours, all equipment', '€39/mo'), ('Gym + classes', 'unlimited classes, booking 7 days ahead', '€59/mo'),
                      ('Student', 'open gym, with a student card', '€29/mo'), ('Day pass', 'one visit, any time', '€9')]),
           ('Classes', [('Hyrox', 'run, sled, wall balls: 60 min', 'Mon · Wed · Fri'), ('Strength', 'barbell basics in small groups', 'Tue · Thu'),
                        ('Mobility', 'stretch and recover: 45 min', 'Daily'), ('Spin', 'climbs and sprints: 45 min', 'Mon · Thu · Sat')]),
           ('Coaching', [('Intro session', 'a plan for your first month', 'Free'), ('Personal training', '60 min, one to one', '€45'),
                         ('Pack of 10', 'personal training sessions', '€390'), ('Nutrition check', '30 min with a coach', '€25')])],
    facts=[('€1', 'First month', 'Try everything for a month before you decide.'), ('0', 'Contracts', 'Cancel any month, online, in a minute.'),
           ('12', 'Coaches', 'There is always someone on the floor to help.')],
    book=dict(head=('Book a class', 'Save <em>your</em> spot.', 'Members book up to seven days ahead. Your first class with the €1 month is on us.'),
              groups=[('svc', 'Class', ['Hyrox', 'Strength', 'Mobility', 'Spin'])],
              slots=['07:00', '08:00', '12:15', '17:00', '18:30', '19:30'], svc_name='a class',
              need=['svc', 'day', 'time'], sum=['svc', 'day', 'time'], button='Book the class', done_title='You are in', done='Bring water and a towel.'),
    hours=['00:00-24:00'] * 7,
    visit_head=('Visit', 'Open <em>every</em> hour of the year.'), address='Foundry Road 21, Dock Quarter', phone=DK_PHONE, email=DK_EMAIL)

# ---------------------------------------------------------------- 6. dentist
D['dental'] = dict(
    name='dentia', desc='A calm dental clinic with clear prices and online booking.',
    fonts=[('Instrument Sans', 'instrument-sans', [(400, 'normal'), (500, 'normal'), (600, 'normal'), (700, 'normal')])],
    vars=dict(bg='#F5F8FD', fg='#0D2350', mut='#56688F', ac='#2E5BE8', acf='#fff', card='#fff', line='rgba(13,35,80,.11)',
              fd='"Instrument Sans",system-ui,sans-serif', fb='"Instrument Sans",system-ui,sans-serif', dw='600', dt='none', ds='-.045em', de='normal', r='12px', rl='20px'),
    logo='<i></i>dentia', links=[('Treatments', '#offer'), ('Book', '#book'), ('Visit', '#visit')], cta='Book a visit',
    css='''.lg{font-size:24px;font-weight:700;letter-spacing:-.03em;display:flex;align-items:center;gap:10px}.lg i{width:22px;height:22px;border-radius:50%;background:var(--ac)}
.nav{font-weight:500}.nav .cta{background:var(--fg)}
.hero{position:relative;min-height:min(720px,calc(100svh - 110px));display:flex;flex-direction:column;justify-content:space-between;gap:40px;padding-bottom:clamp(24px,4vw,44px)}
.orb{position:absolute;right:clamp(-120px,2vw,60px);top:0;width:clamp(300px,40vw,560px);aspect-ratio:1;border-radius:50%;background:radial-gradient(circle at 35% 30%,#fff 0%,#CFE0FF 30%,#6E9BFF 70%,#2E5BE8 100%);box-shadow:0 60px 120px -40px rgba(46,91,232,.6);z-index:-1;animation:fl 9s ease-in-out infinite}
.orb2{position:absolute;right:clamp(200px,36vw,520px);top:clamp(300px,34vw,440px);width:clamp(70px,9vw,130px);aspect-ratio:1;border-radius:50%;background:radial-gradient(circle at 35% 30%,#fff,#9EC0FF 60%,#4D7BF5);z-index:-1;animation:fl 7s ease-in-out infinite reverse}
@keyframes fl{50%{transform:translateY(-18px)}}
.hero h1{font-size:clamp(3rem,7.2vw,6.2rem);font-weight:600;line-height:.98;letter-spacing:-.055em;max-width:12ch;padding-top:clamp(20px,4vw,50px)}
.hero h1 span{color:var(--ac)}
.hero .sub{margin-top:24px;font-size:1.2rem;color:var(--mut);max-width:520px}
.nx{display:inline-flex;align-items:center;gap:14px;margin-top:28px;background:#fff;border-radius:16px;padding:14px 18px;box-shadow:0 30px 60px -28px rgba(13,35,80,.35)}
.nx small{display:block;color:var(--mut);font-size:.82rem}.nx b{font-size:1.15rem}
.nx i{width:40px;height:40px;border-radius:12px;background:#EAF0FE;display:grid;place-items:center;color:var(--ac);font-style:normal;font-size:20px}
.tr{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.tr a{background:#fff;border-radius:18px;padding:20px 22px;box-shadow:0 1px 0 rgba(13,35,80,.06),inset 0 0 0 1px var(--line);transition:transform .2s}
.tr a:hover{transform:translateY(-3px)}
.tr h4{font-size:1.15rem;letter-spacing:-.02em}.tr p{font-size:.92rem;color:var(--mut);margin-top:4px}
@media (max-width:820px){.tr{grid-template-columns:1fr 1fr}.orb{opacity:.55;right:-90px}.orb2{display:none}.hero{min-height:0}}''',
    hero='''<section class="w hero"><div class="orb"></div><div class="orb2"></div>
<div><h1>A calm dentist in the <span>city centre.</span></h1><p class="sub">Painless check-ups, clear prices before we start and online booking for this week.</p>
<a class="nx" href="#book"><i>◷</i><span><small>Next free visit</small><b data-next>…</b></span></a></div>
<div class="tr"><a href="#offer"><h4>Check-up</h4><p>from €35</p></a><a href="#offer"><h4>Hygiene</h4><p>from €60</p></a><a href="#offer"><h4>Whitening</h4><p>from €180</p></a><a href="#offer"><h4>Implants</h4><p>free consultation</p></a></div></section>''',
    offer_head=('Treatments and prices', 'Clear prices, <em>before</em> we start.'),
    offer=[('General', [('Check-up', 'exam, X-ray if needed, a plan', '€35'), ('Filling', 'tooth-coloured, one surface', 'from €70'),
                        ('Root canal', 'under a microscope', 'from €290'), ('Emergency visit', 'same day, pain relief', '€50')]),
           ('Hygiene', [('Scaling & polishing', '45 min', '€60'), ('Airflow', 'stain removal', '€45'),
                        ('Kids hygiene', 'with fluoride', '€30'), ('Fissure sealing', 'per tooth', '€25')]),
           ('Aesthetic', [('Whitening', 'in-clinic, one visit', '€180'), ('Home whitening', 'custom trays and gel', '€150'),
                          ('Veneers', 'consultation and plan', 'free'), ('Clear aligners', 'scan and plan', 'free')])],
    facts=[('0', 'Surprise costs', 'You get a written plan with prices before any treatment.'), ('Same', 'Day for pain', 'Emergency visits on the day you call.'),
           ('8–20', 'Weekday hours', 'Early and late visits, so you do not miss work.')],
    book=dict(head=('Book a visit', 'Book <em>in</em> a minute.', 'Pick the reason for your visit and a free time. We will confirm by text message.'),
              groups=[('svc', 'Reason for the visit', ['Check-up', 'Hygiene', 'Whitening', 'Pain or emergency'])],
              slots=['08:00', '09:00', '10:30', '12:00', '13:30', '15:00', '16:30', '18:00', '19:00'], svc_name='a reason for the visit',
              need=['svc', 'day', 'time'], sum=['svc', 'day', 'time'], button='Book the visit', done='We will text you a confirmation.'),
    hours=['08:00-20:00', '08:00-20:00', '08:00-20:00', '08:00-20:00', '08:00-18:00', '09:00-14:00', ''],
    visit_head=('Visit', 'Right in the <em>centre.</em>'), address='Market Square 7, second floor', phone=DK_PHONE, email=DK_EMAIL)

# ---------------------------------------------------------------- 7. car service
D['auto'] = dict(
    name='motora.', desc='A car service for diagnostics, oil changes, brakes and tyres, with booking by plate number.',
    fonts=[('Space Grotesk', 'space-grotesk', [(400, 'normal'), (500, 'normal'), (600, 'normal'), (700, 'normal')]), ('JetBrains Mono', 'jetbrains-mono', [(500, 'normal')])],
    vars=dict(bg='#151618', fg='#ECEAE6', mut='#9B9893', ac='#FF5A1F', acf='#151618', card='#1C1D20', line='#34353A',
              fd='"Space Grotesk",system-ui,sans-serif', fb='"Space Grotesk",system-ui,sans-serif', dw='700', dt='uppercase', ds='-.05em', de='normal', r='0px', rl='0px',
              fm='"JetBrains Mono",monospace'),
    logo='motora<b>.</b>', links=[('Services', '#offer'), ('Book', '#book'), ('Visit', '#visit')], cta='Book a service',
    css='''body{background-image:linear-gradient(rgba(236,234,230,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(236,234,230,.045) 1px,transparent 1px);background-size:60px 60px}
.nav{font-size:14px;font-weight:500;text-transform:uppercase;letter-spacing:.08em}
.lg{font-size:26px;font-weight:700;letter-spacing:-.03em;text-transform:none}.lg b{color:var(--ac)}.nav .cta{font-weight:700}
.kick{font-family:var(--fm);font-weight:500}
.tag{font-family:var(--fm);font-size:14px;color:var(--ac);letter-spacing:.06em;padding-top:clamp(20px,4vw,40px)}
.hero h1{font-size:clamp(3.4rem,10.6vw,9.6rem);font-weight:700;line-height:.88;letter-spacing:-.06em;text-transform:uppercase;margin-top:14px}
.hero h1 span{color:var(--ac)}
.hrow{display:flex;justify-content:space-between;align-items:flex-end;gap:32px;flex-wrap:wrap;margin-top:clamp(30px,5vw,60px)}
.sv{display:grid;grid-template-columns:repeat(4,minmax(110px,165px));border-top:1px solid var(--line)}
.sv a{padding:16px 16px 0 0}.sv i{font-family:var(--fm);font-style:normal;color:var(--ac);font-size:13px}.sv h4{font-size:1.25rem;margin-top:6px;letter-spacing:-.02em}
.fm{width:min(100%,400px);background:var(--fg);color:#151618;padding:22px}
.fm h4{font-size:14px;text-transform:uppercase;letter-spacing:.08em}
.fm .plate{margin-top:12px;max-width:none;box-shadow:inset 0 0 0 2px #151618}
.fm button{width:100%;margin-top:10px;background:#151618;color:var(--fg);padding:14px;font-weight:600}
.it b{font-family:var(--fm);font-weight:500;font-size:1.05rem}.fact b{font-family:var(--fm);font-weight:500;letter-spacing:-.04em}
@media (max-width:820px){.sv{grid-template-columns:1fr 1fr;width:100%}}''',
    hero='''<section class="w hero"><p class="tag">// SERVICE · DIAGNOSTICS · TYRES</p><h1>Fixed today,<br>not next <span>week.</span></h1>
<div class="hrow"><div class="sv"><a href="#offer"><i>01</i><h4>Diagnostics</h4></a><a href="#offer"><i>02</i><h4>Oil &amp; filters</h4></a><a href="#offer"><i>03</i><h4>Brakes</h4></a><a href="#offer"><i>04</i><h4>Tyre hotel</h4></a></div>
<form class="fm" data-hand="plate"><h4>Book by plate number</h4><label class="plate"><b>EU</b><input aria-label="Plate number" placeholder="KLM 482" maxlength="9"></label><button type="submit">See free slots →</button></form></div></section>''',
    offer_head=('// Price list', 'Fixed prices. <em>No</em> surprises.'),
    offer=[('Service', [('Diagnostics', 'full computer scan and a report', '€35'), ('Oil & filters', 'oil, oil filter, air filter', 'from €89'),
                        ('Annual service', 'all fluids, filters, 40-point check', 'from €169'), ('Air conditioning', 'refill and disinfection', '€59')]),
           ('Brakes', [('Brake pads', 'front or rear axle', 'from €79'), ('Discs & pads', 'front or rear axle', 'from €159'),
                       ('Brake fluid', 'full change', '€45'), ('Handbrake', 'adjustment', '€25')]),
           ('Tyres', [('Tyre change', 'four wheels, balancing included', '€49'), ('Tyre hotel', 'a season of storage, washed', '€39'),
                      ('Puncture repair', 'while you wait', '€15'), ('Wheel alignment', 'with a printout', '€45')])],
    facts=[('90%', 'Done the same day', 'Most repairs are ready the day you bring the car in.'), ('2 yrs', 'Warranty', 'On parts and labour for every repair.'),
           ('24/7', 'Key drop', 'Leave the car at night, pick it up after work.')],
    book=dict(head=('// Booking', 'Book by <em>plate</em> number.', 'Enter your plate, pick the service and a free time. We call you if we find anything else.'),
              groups=[('svc', 'Service', ['Diagnostics', 'Oil & filters', 'Brakes', 'Tyre change'])], plate=True,
              slots=['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'], time_label='Drop-off time',
              need=['svc', 'day', 'time'], sum=['plate', 'svc', 'day', 'time'], button='Book the service', done='Bring the car at the drop-off time.'),
    hours=['08:00-18:00', '08:00-18:00', '08:00-18:00', '08:00-18:00', '08:00-18:00', '09:00-14:00', ''],
    visit_head=('// Visit', 'Easy to <em>find</em>, easy to park.'), address='Ring Road 88, Industrial Park', phone=DK_PHONE, email=DK_EMAIL)

# ---------------------------------------------------------------- 8. architecture studio
D['arch'] = dict(
    name='Atelier Nord', desc='An architecture studio for private houses, small public buildings and interiors.',
    fonts=[('Syne', 'syne', [(500, 'normal'), (600, 'normal'), (700, 'normal'), (800, 'normal')]), ('Inter', 'inter', [(400, 'normal'), (500, 'normal'), (600, 'normal')])],
    vars=dict(bg='#E8E5DF', fg='#111111', mut='#56524B', ac='#111111', acf='#E8E5DF', card='#F0EEE9', line='rgba(17,17,17,.15)',
              fd='Syne,system-ui,sans-serif', fb='Inter,system-ui,sans-serif', dw='700', dt='none', ds='-.055em', de='normal', r='99px', rl='6px'),
    logo='ATELIER NORD', links=[('Projects', '#offer'), ('Start a project', '#book'), ('Studio', '#visit')], cta='Start a project',
    css='''.lg{font-family:Syne;font-weight:800;font-size:22px;letter-spacing:-.02em}
.nav .cta{background:transparent;color:var(--fg);box-shadow:inset 0 0 0 1px var(--fg)}
.hero .top{display:flex;justify-content:space-between;align-items:flex-start;gap:32px;flex-wrap:wrap;padding-top:clamp(16px,3vw,30px)}
.hero h1{font-family:Syne;font-weight:700;font-size:clamp(3.4rem,10vw,8.6rem);line-height:.88;letter-spacing:-.06em}
.hero .meta{max-width:320px;font-size:1.06rem;color:var(--mut);padding-top:clamp(0px,2vw,24px)}
.gr{display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:16px;height:clamp(260px,28vw,360px);margin-top:clamp(30px,5vw,56px)}
.gr a{position:relative;border-radius:6px;overflow:hidden;transition:transform .3s}.gr a:hover{transform:scale(.985)}
.a{background:linear-gradient(180deg,#C9C2B6 0 58%,#A39A8B 58% 100%)}
.a:before{content:"";position:absolute;left:12%;right:30%;top:22%;bottom:42%;background:#F1EEE8;box-shadow:inset 0 -60px 0 #DDD7CC}
.a:after{content:"";position:absolute;left:52%;right:8%;top:36%;bottom:42%;background:#5B544A}
.b{background:linear-gradient(160deg,#2A2825,#4A453F)}
.b:before{content:"";position:absolute;left:18%;right:18%;top:18%;bottom:0;background:linear-gradient(90deg,#D8D1C4 0 49%,transparent 49% 51%,#CFC7B9 51%);border-radius:120px 120px 0 0}
.c{background:#B9B2A5}.c:before{content:"";position:absolute;inset:14% 14% 0 14%;background:repeating-linear-gradient(90deg,#EDE9E2 0 18px,#9C9486 18px 22px)}
.gr span{position:absolute;left:14px;bottom:12px;font-size:13px;color:#fff;mix-blend-mode:difference}
.it b{font-family:Inter;font-weight:500;font-size:1rem;color:var(--mut)}
@media (max-width:760px){.lg{font-size:18px;white-space:nowrap}.gr{grid-template-columns:1fr 1fr;height:auto}.gr a{height:200px}.gr .a{grid-column:1/-1}}''',
    hero='''<section class="w hero"><div class="top"><h1>Homes with<br>quiet light.</h1><p class="meta">An architecture studio by the northern coast. Private houses, small public buildings and interiors, from the first sketch to the last detail on site.</p></div>
<div class="gr"><a class="a" href="#offer"><span>Villa on the dunes · 2025</span></a><a class="b" href="#offer"><span>Forest chapel · 2024</span></a><a class="c" href="#offer"><span>Town library · 2026</span></a></div></section>''',
    offer_head=('Selected projects', 'Built to <em>last</em> a lifetime.'),
    offer=[('Houses', [('Villa on the dunes', 'timber house, sea view, 2025', '240 m²'), ('Pine house', 'family home in a forest clearing, 2024', '180 m²'),
                       ('Long barn', 'farm building turned into a home, 2023', '310 m²'), ('Lake cabin', 'weekend house on stilts, 2022', '64 m²')]),
           ('Public', [('Town library', 'reading rooms and a garden, 2026', '1,900 m²'), ('Forest chapel', 'brick and light, 2024', '140 m²'),
                       ('Harbour pavilion', 'café and waiting room, 2023', '320 m²')]),
           ('Interiors', [('Old town flat', 'renovation, 1890s building, 2025', '96 m²'), ('Bakery', 'shop and kitchen, 2024', '120 m²'),
                          ('Studio loft', 'workspace for eight people, 2023', '210 m²')])],
    facts=[('3', 'Architects', 'A small team: you work with the same people from start to finish.'), ('1:1', 'Detail', 'We draw every joint, so the site has nothing to guess.'),
           ('A+', 'Energy class', 'Our houses use little energy as a rule, not as an extra.')],
    book=dict(head=('Start a project', 'Tell us about <em>your</em> place.', 'A few details are enough for a first conversation. We reply within two working days.'),
              groups=[('type', 'Project', ['New house', 'Renovation', 'Interior', 'Public building']), ('size', 'Approximate size', ['Under 100 m²', '100–250 m²', 'Over 250 m²']),
                      ('when', 'Start', ['This year', 'Next year', 'Not sure yet'])], days=False, email=True,
              message='The site, the budget, anything you already know (optional)',
              need=['type', 'size', 'when'], sum=['type', 'size', 'when'], button='Send', done='We will reply within two working days.'),
    hours=['09:00-17:00', '09:00-17:00', '09:00-17:00', '09:00-17:00', '09:00-16:00', '', ''],
    visit_head=('Studio', 'Visits by <em>appointment.</em>'), address='Harbour Lane 2, North Quay', phone=DK_PHONE, email=DK_EMAIL)

if __name__ == '__main__':
    os.makedirs(OUT, exist_ok=True)
    for k, d in D.items():
        d['phone'] = d['phone']
        open(os.path.join(OUT, f'{k}.html'), 'w', encoding='utf-8').write(page(k, d))
    print(len(D), 'demos written to', OUT)
