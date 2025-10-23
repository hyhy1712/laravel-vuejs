import {throwForbiddenException} from "@/helpers/exceptionHelper.js";

export default function abilities({next, store, abilities}) {
    let can = store.authStore.hasPermissions(abilities);
    if (can !== true) {
        throwForbiddenException();
    }
    return next();
}
