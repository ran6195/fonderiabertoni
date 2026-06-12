/* Essentials YOOtheme Pro 3.0.7 build 0519.1530; ZOOlanders https://www.zoolanders.com; Copyright (C) Joolanders, SL; http://www.gnu.org/licenses/gpl.html GNU/GPL */

import formComponent from './Form';

import MessageAction from '../../form-action/actions/Message/script.js';
import DownloadAction from '../../form-action/actions/Download/script.js';
import RedirectAction from '../../form-action/actions/Redirect/script.js';

import RecaptchaCaptcha from '../../form-captcha/elements/recaptcha/recaptcha.js';
import HcaptchaCaptcha from '../../form-captcha/elements/hcaptcha/hcaptcha.js';
import TurnstileCaptcha from '../../form-captcha/elements/turnstile/turnstile.js';
import FriendlyCaptcha from '../../form-captcha/elements/frcaptcha/js/frcaptcha.js';

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
} else {
    init();
}

function init() {
    const { UIkit } = window;

    if (!UIkit?.version?.startsWith('3.')) {
        throw new Error('YOOessentials Form: UIkit 3.x is required.');
    }

    UIkit.component('ye-form', formComponent);
    UIkit.component('yooessentials-form', formComponent); // Backwards compatibility

    DownloadAction(UIkit);
    MessageAction(UIkit);
    RedirectAction(UIkit);

    RecaptchaCaptcha(UIkit);
    HcaptchaCaptcha(UIkit);
    TurnstileCaptcha(UIkit);
    FriendlyCaptcha(UIkit);
}
