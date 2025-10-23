import {throwForbiddenException} from "@/helpers/exceptionHelper.js";

export default function notAllowLoggedIn({next, store}) {
    if (store.authStore.isLoggedIn()) {
        throwForbiddenException();
    }
    return next();
}
