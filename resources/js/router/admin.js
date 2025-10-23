import auth from "@/middleware/auth.js";
import ability from "@/middleware/ability.js";
import notAllowLoggedIn from "@/middleware/notAllowLoggedIn.js";
import abilities from "@/middleware/abilities.js";
import menuSelected from "@/middleware/menuSelected.js";
import routeNameConstant from "@/constants/routeNameConstant.js";
import permissionConstant from "@/constants/permissionConstant.js";
import SidebarKeyConstant from "@/constants/sidebarKeyConstant.js";

const admin = [
    {
        path: "/login",
        name: routeNameConstant.LOGIN,
        component: () => import("../views/Login.vue"),
        meta: {
            middleware: notAllowLoggedIn
        }
    },

    {
        path: "/",
        component: () => import("../layouts/admin.vue"),
        meta: {
            middleware: [auth, menuSelected]
        },
        children: [
            {
                path: "",
                name: routeNameConstant.HOME_PAGE,
                component: () => import("../views/HomePage.vue"),
                meta: {}
            },
            {
                path: "dashboard",
                name: routeNameConstant.DASHBOARD,
                component: () => import("../views/Dashboard.vue"),
                meta: {
                    middleware: {function: abilities, abilities: permissionConstant.DASHBOARD_VIEW},
                    sidebarKey: SidebarKeyConstant.DASHBOARD
                }
            },
            {
                path: "/master-data",
                children: [
                    {
                        path: "",
                        name: routeNameConstant.MASTER_DATA_VIEW,
                        component: () => import("../views/master-data/List.vue"),
                        meta: {
                            middleware: {function: ability, ability: permissionConstant.MASTER_DATA_VIEW},
                            sidebarKey: SidebarKeyConstant.MASTER_DATA
                        }
                    },
                    {
                        path: "provinces",
                        name: routeNameConstant.PROVINCE_VIEW,
                        component: () => import("@/views/master-data/provinces/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.PROVINCE_VIEW},
                            sidebarKey: SidebarKeyConstant.MASTER_DATA
                        }
                    },
                    {
                        path: "districts",
                        name: routeNameConstant.DISTRICT_VIEW,
                        component: () => import("@/views/master-data/districts/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.DISTRICT_VIEW},
                            sidebarKey: SidebarKeyConstant.MASTER_DATA
                        }
                    },
                    {
                        path: "posms",
                        name: routeNameConstant.POSMS_VIEW,
                        component: () => import("@/views/master-data/posms/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.POSMS_VIEW},
                            sidebarKey: SidebarKeyConstant.MASTER_DATA
                        }
                    },
                    {
                        path: "categories",
                        name: routeNameConstant.CATEGORIES_VIEW,
                        component: () => import("@/views/master-data/categories/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.CATEGORIES_VIEW},
                            sidebarKey: SidebarKeyConstant.MASTER_DATA
                        }
                    },
                    {
                        path: "campaigns",
                        name: routeNameConstant.CAMPAIGN_VIEW,
                        component: () => import("@/views/master-data/campaigns/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.CAMPAIGN_VIEW},
                            sidebarKey: SidebarKeyConstant.MASTER_DATA
                        }
                    },
                    {
                        path: "product-groups",
                        name: routeNameConstant.PRODUCT_GROUP_VIEW,
                        component: () => import("@/views/master-data/product-group/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.PRODUCT_GROUP_VIEW},
                            sidebarKey: SidebarKeyConstant.MASTER_DATA
                        }
                    },
                    {
                        path: "packages",
                        name: routeNameConstant.PACKAGES_VIEW,
                        component: () => import("@/views/master-data/packages/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.PACKAGES_VIEW},
                            sidebarKey: SidebarKeyConstant.MASTER_DATA
                        }
                    }
                ]
            },
            {
                path: "/roles",
                children: [
                    {
                        path: "",
                        name: routeNameConstant.ROLE_VIEW,
                        component: () => import("../views/roles/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.ROLE_VIEW},
                            sidebarKey: SidebarKeyConstant.ROLE
                        }
                    },
                    {
                        path: "create",
                        name: routeNameConstant.ROLE_CREATE,
                        component: () => import("../views/roles/Create.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.ROLE_CREATE},
                            sidebarKey: SidebarKeyConstant.ROLE
                        }
                    },
                    {
                        path: ":id/edit",
                        name: routeNameConstant.ROLE_EDIT,
                        component: () => import("../views/roles/Edit.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.ROLE_EDIT},
                            sidebarKey: SidebarKeyConstant.ROLE
                        }
                    }
                ]
            },
            {
                path: "/users",
                children: [
                    {
                        path: "",
                        name: routeNameConstant.USER_VIEW,
                        component: () => import("../views/users/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.USER_VIEW},
                            sidebarKey: SidebarKeyConstant.USER
                        }
                    },
                    {
                        path: "create",
                        name: routeNameConstant.USER_CREATE,
                        component: () => import("../views/users/Create.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.USER_CREATE},
                            sidebarKey: SidebarKeyConstant.USER
                        }
                    },
                    {
                        path: ":id/edit",
                        name: routeNameConstant.USER_EDIT,
                        component: () => import("../views/users/Edit.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.USER_EDIT},
                            sidebarKey: SidebarKeyConstant.USER
                        }
                    }
                ]
            },
            {
                path: "/delivery-note",
                children: [
                    {
                        path: "",
                        name: routeNameConstant.DELIVERY_NOTE_VIEW,
                        component: () => import("../views/delivery-notes/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.USER_VIEW},
                            sidebarKey: SidebarKeyConstant.DELIVERY_NOTE
                        }
                    },
                    {
                        path: ":id/edit",
                        name: routeNameConstant.DELIVERY_NOTE_EDIT,
                        component: () => import("../views/delivery-notes/Edit.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.DASHBOARD_VIEW},
                            sidebarKey: SidebarKeyConstant.DELIVERY_NOTE
                        }
                    }
                ]
            },
            {
                path: "/order",
                children: [
                    {
                        path: "",
                        name: routeNameConstant.ORDER_VIEW,
                        component: () => import("../views/orders/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.ORDER_VIEW},
                            sidebarKey: SidebarKeyConstant.ORDER
                        }
                    },
                    {
                        path: "create",
                        name: routeNameConstant.ORDER_CREATE,
                        component: () => import("../views/orders/Create.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.ORDER_CREATE},
                            sidebarKey: SidebarKeyConstant.ORDER
                        }
                    },
                    {
                        path: ":id/edit",
                        name: routeNameConstant.ORDER_EDIT,
                        component: () => import("../views/orders/Edit.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.ORDER_EDIT},
                            sidebarKey: SidebarKeyConstant.ORDER
                        }
                    }
                ]
            },
            {
                path: "/groups",
                children: [
                    {
                        path: "",
                        name: routeNameConstant.GROUP_VIEW,
                        component: () => import("../views/groups/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.GROUP_VIEW},
                            sidebarKey: SidebarKeyConstant.GROUP
                        }
                    },
                    {
                        path: "create",
                        name: routeNameConstant.GROUP_CREATE,
                        component: () => import("../views/groups/Create.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.GROUP_CREATE},
                            sidebarKey: SidebarKeyConstant.GROUP
                        }
                    },
                    {
                        path: ":id/edit",
                        name: routeNameConstant.GROUP_EDIT,
                        component: () => import("../views/groups/Edit.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.GROUP_EDIT},
                            sidebarKey: SidebarKeyConstant.GROUP
                        }
                    }
                ]
            },
            {
                path: "/ai-analysis-task",
                children: [
                    {
                        path: "",
                        name: routeNameConstant.AI_ANALYSIS_TASK_VIEW,
                        component: () => import("../views/ai/analysis/task/List.vue"),
                        meta: {
                            middleware: {function: abilities, abilities: permissionConstant.AI_ANALYSIS_TASK_VIEW},
                            sidebarKey: SidebarKeyConstant.AI
                        }
                    },
                ]
            },
        ]
    },
    {
        path: "/order",
        meta: {
            middleware: [auth, menuSelected]
        },
        children: [
            {
                path: "/orders/show-multiple-pdf", // URL hiển thị nhiều đơn hàng PDF
                name: routeNameConstant.ORDERS_SHOW_MULTIPLE_PDF, // thêm hằng số mới trong routeNameConstant
                component: () => import("../views/orders/MultiplePdf.vue"),
            },
            {
                path: "/order/:id/show-pdf",
                name: routeNameConstant.ORDER_SHOW_PDF,
                component: () => import("../views/orders/Pdf.vue"),
            }
        ]
    },
];

export default admin;
