import { site } from "@/data/site";
import { buildMetadata } from "@/lib/seo";

export const metadata = buildMetadata({
  title: "Privatumo politika",
  description: "Kaip UOLOS.LT tvarko per svetainę pateiktus asmens duomenis.",
  path: "/privatumo-politika/",
});

export default function PrivacyPage() {
  return (
    <section className="pt-[clamp(64px,10vw,120px)] pb-[clamp(88px,12vw,150px)]">
      <div className="wrap max-w-[820px]">
        <p className="eyebrow">Dokumentai</p>
        <h1 className="h1 mb-10">Privatumo politika</h1>
        <div className="prose">
          <p className="!text-stone text-[.9rem]">Atnaujinta 2026 m. lapkričio 29 d.</p>
          <p>Ši privatumo politika paaiškina, kaip tvarkomi asmens duomenys, kuriuos pateikiate naudodamiesi svetaine {site.url.replace(/^https?:\/\//, "")}.</p>

          <h2>Duomenų valdytojas</h2>
          <p>
            {site.owner}, vykdantis individualią veiklą (individualios veiklos pažymos Nr. {site.ivp}), toliau — „mes“.<br />
            El. paštas: <a href={`mailto:${site.email}`}>{site.email}</a>, telefonas: <a href={site.phoneHref}>{site.phone}</a>.
          </p>

          <h2>Kokius duomenis renkame</h2>
          <ul>
            <li>Užklausos formoje pateiktus duomenis: vardą, el. pašto adresą, telefono numerį, projekto aprašymą ir, jei pridedate, interjero nuotrauką ar projekto failą.</li>
            <li>Duomenis, kuriuos pateikiate susisiekę telefonu ar el. paštu.</li>
          </ul>

          <h2>Kam naudojame duomenis</h2>
          <p>Duomenis naudojame tik tam, kad atsakytume į jūsų užklausą, parengtume pasiūlymą ir susisiektume dėl projekto. Duomenų tvarkymo pagrindas — jūsų sutikimas ir veiksmai prieš sudarant sutartį (BDAR 6 str. 1 d. a ir b punktai).</p>
          <p>Duomenis pateikti nėra privaloma, tačiau be vardo, el. pašto ir užklausos aprašymo negalėsime jums atsakyti. Automatizuotų sprendimų, įskaitant profiliavimą, nepriimame.</p>

          <h2>Kas gali matyti duomenis</h2>
          <p>Svetainė talpinama „Netlify, Inc.“ serveriuose, o užklausų forma siunčiama el. paštu per „FormSubmit“ (formsubmit.co) paslaugą. Šie paslaugų teikėjai duomenis tvarko tik tam, kad svetainė veiktų ir užklausa pasiektų mus. Duomenų neparduodame ir neperduodame tretiesiems asmenims rinkodaros tikslais.</p>

          <h2>Duomenų perdavimas už ES ribų</h2>
          <p>Minėti paslaugų teikėjai gali tvarkyti duomenis Jungtinėse Amerikos Valstijose. Toks perdavimas vykdomas taikant BDAR numatytas apsaugos priemones — Europos Komisijos patvirtintas standartines sutarčių sąlygas arba ES ir JAV duomenų apsaugos sistemą (EU–US Data Privacy Framework), jei paslaugų teikėjas joje dalyvauja.</p>

          <h2>Kiek laiko saugome</h2>
          <p>Užklausų duomenis saugome ne ilgiau kaip 2 metus nuo paskutinio bendravimo, jei sutartis nesudaroma. Jei projektą vykdome, su juo susijusius dokumentus saugome tiek, kiek reikalauja teisės aktai (pvz., buhalterinės apskaitos dokumentus). Pasibaigus terminui duomenys ištrinami.</p>

          <h2>Jūsų teisės</h2>
          <p>Turite teisę:</p>
          <ul>
            <li>susipažinti su savo duomenimis ir gauti jų kopiją;</li>
            <li>reikalauti juos ištaisyti arba ištrinti;</li>
            <li>apriboti jų tvarkymą arba nesutikti su tvarkymu;</li>
            <li>gauti savo duomenis susistemintu, įprastai naudojamu formatu ir perduoti juos kitam valdytojui (duomenų perkeliamumas);</li>
            <li>bet kada atšaukti sutikimą — tai neturi įtakos iki atšaukimo atlikto tvarkymo teisėtumui.</li>
          </ul>
          <p>Į prašymus atsakome ne vėliau kaip per vieną mėnesį. Jei manote, kad jūsų duomenys tvarkomi netinkamai, galite pateikti skundą Valstybinei duomenų apsaugos inspekcijai (vdai.lrv.lt).</p>

          <h2>Slapukai</h2>
          <p>Svetainė nenaudoja reklaminių ar analitinių slapukų. Jei ateityje jie bus įdiegti, apie tai informuosime šioje politikoje ir prieš juos naudodami paprašysime jūsų sutikimo.</p>

          <h2>Kontaktai</h2>
          <p>Dėl duomenų tvarkymo kreipkitės el. paštu <a href={`mailto:${site.email}`}>{site.email}</a> arba telefonu <a href={site.phoneHref}>{site.phone}</a>.</p>
        </div>
      </div>
    </section>
  );
}
