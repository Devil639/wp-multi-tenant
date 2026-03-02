# WordPress Multi-Tenant Theme Project

Maine ye theme ek assignment ke liye banayi hai jisme ek hi WordPress installation par multiple "Tenants" (alag-alag clients) ko handle kiya ja sakta hai. Har tenant ka apna alag branding aur configuration hai jo JSON files se control hota hai.

## 🛠 Maine isme kya-kya kaam kiya hai:

1.  **OOP Architecture:** Poora logic `inc/Core.php` mein classes aur namespaces use karke likha hai taaki code organize rahe.
2.  **JSON Based Config:** Saari settings (Logo, Colors, Fonts) `configs/` folder ki JSON files se aati hain. `default.json` main file hai aur baki files overrides ke liye hain.
3.  **Dynamic CSS Variables:** Inline CSS ki jagah maine `:root` variables use kiye hain. Jaise hi tenant change hota hai, variables ke through colors aur border-radius turant badal jate hain.
4.  **No-Reload AJAX Switcher:** Header mein ek dropdown hai. Jab hum tenant switch karte hain, toh page reload nahi hota, AJAX ke zariye data fetch hota hai aur JS turant UI update kar deti hai.
5.  **Performance (Caching):** Har baar JSON file read na karni pade, isliye maine WordPress ka **Transients API** use kiya hai data cache karne ke liye.
6.  **SEO & Favicon:** Har client ka apna Page Title suffix aur Favicon set kiya hai hooks ke zariye.

## Folder Structure

- `assets/css/main.css` - Saari layout styling aur transitions.
- `assets/js/switcher.js` - AJAX call aur live UI update ka logic.
- `configs/` - Isme `default.json`, `tenant1.json` aur `tenant2.json` hain.
- `inc/Core.php` - Ye theme ka main engine hai jo sab kuch handle karta hai.

## Setup instructions

1. Is theme folder ko apne WordPress `/themes/` folder mein daalo.
2. Dashboard se "Multi-Tenant Theme" activate karo.
3. Bas, ab header mein dropdown se tenants switch karke check kar lo.

##  Technical Logic (Short Summary)

- **Detection:** Cookie se pata chalta hai kaunsa tenant active hai.
- **Merging:** PHP ka `array_replace_recursive` use kiya hai taaki Global default config aur Tenant config aapas mein merge ho sakein.
- **Security:** Saare inputs ko sanitize kiya hai aur outputs ko escape kiya hai WordPress standards ke hisaab se.
