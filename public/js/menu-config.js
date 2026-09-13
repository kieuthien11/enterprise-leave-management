const MENU_CONFIG = [
    {
        href: "/user",
        icon: "👤",
        label: "Quản lý người dùng",
        roles: ["admin"]
    },
    {
        href: "/department",
        icon: "🏢",
        label: "Quản lý phòng ban",
        roles: ["admin"]
    },
    {
        href: "/leave-type",
        icon: "🗓️",
        label: "Quản lý loại nghỉ phép",
        roles: ["admin"]
    },
    {
        href: "/position",
        icon: "💼",
        label: "Quản lý chức vụ",
        roles: ["admin"]
    },
    {
        href: "/workflow",
        icon: "⚙️",
        label: "Quản lý quy trình",
        roles: ["admin"]
    },
    {
        href: "/",
        icon: "📊",
        label: "Dashboard",
        roles: ["manager", "staff"]
    },
    {
        href: "/follow-user",
        icon: "👤",
        label: "Theo dõi nhân viên",
        roles: ["manager"]
    },
    {
        href: "/leave",
        icon: "📝",
        label: "Nghỉ phép",
        roles: ["manager", "staff"]
    },
    {
        href: "/leave/approval",
        icon: "✅",
        label: "Phê duyệt nghỉ phép",
        roles: ["manager"]
    },
    {
        href: "/audit-log",
        icon: "📜",
        label: "Lịch sử hoạt động",
        roles: ["admin", "manager", "staff"]
    }
];