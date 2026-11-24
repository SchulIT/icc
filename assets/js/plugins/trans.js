import Translator from "bazinga-translator";
import dePromise from "../translations/de.json";
const de = await dePromise;
Translator.fromJSON(de);

export default {
    install: (app, options) => {
        app.config.globalProperties.$trans = (key, parameters = {}, domain = "messages", locale = "de") => {
            return Translator.trans(key, parameters, domain, locale);
        };

        app.config.globalProperties.$transChoice= (id, number, parameters, domain, locale) => {
            return Translator.transChoice(id, number, parameters, domain, locale);
        };

        app.provide('translator', Translator);
    }
}
