import {throwAuthenticationException} from "@/helpers/exceptionHelper.js";

export default function auth({next, store}) {
    if (!store.authStore.isLoggedIn()) {
        throwAuthenticationException();
    }
    return next();
}
