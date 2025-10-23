
import {authStore} from "@/stores/authStore.js";

export function hasPermissions(permissions) {
    return authStore().hasPermissions(permissions);
}

export function hasAnyPermissions(permissions) {
    return authStore().hasAnyPermission(permissions);
}


