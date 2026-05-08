-- noinspection SqlNoDataSourceInspectionForFile

create database if not exists cjj default charset utf8mb4 collate utf8mb4_unicode_ci;
use cjj;
set names utf8mb4;
set foreign_key_checks = 0;


-- -----------------------------------------------------
-- settings
-- 配置项
-- -----------------------------------------------------
drop table if exists settings;
create table if not exists settings (
    id      int unsigned     not null auto_increment,
    item    varchar(60)      not null default '' comment '配置项目',
    title   varchar(60)      not null default '' comment '配置标题',
    can_set tinyint unsigned not null default 1 comment '是否可以在后台设置',
    type    varchar(100)     not null default '' comment '数据类型',
    content text             not null comment '配置值',
    primary key (id),
    unique index idx_item(item)
)
    engine = innodb
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '配置项';

-- -----------------------------------------------------
-- pieces
-- 片块
-- -----------------------------------------------------
drop table if exists pieces;
create table if not exists pieces (
    id             int unsigned not null auto_increment,
    page           varchar(60)  not null default '' comment '配置项对应的页面',
    name           varchar(60)  not null default '' comment '配置项目',
    note           varchar(200) not null default '' comment '配置项目备注文字',
    ext_type       varchar(60)  not null default '' comment '配置项扩展字段处理类型',
    visible_object tinyint      not null default 0 comment '可查看的对象：0-C端用户、1-B端用户',
    created_at     datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at     datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_name(name)
)
    engine = innodb
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '片块';

-- -----------------------------------------------------
-- piece_items
-- 片块配置项
-- -----------------------------------------------------
drop table if exists piece_items;
create table if not exists piece_items (
    id         int unsigned     not null auto_increment,
    piece_id   int unsigned     not null default '1' comment '配置项目ID',
    title      varchar(50)      not null default '' comment '配置标题文字',
    text       varchar(50)      not null default '' comment '配置描述文字',
    link       varchar(150)     not null default '' comment '配置链接',
    image      varchar(150)     not null default '' comment '配置图片',
    ext        varchar(255)     not null default '' comment '配置扩展信息',
    ext_type   varchar(60)      not null default '' comment '配置项扩展字段处理类型',
    seq_no     tinyint unsigned not null default '0' comment '配置图片',
    status     tinyint unsigned not null default 0 comment '状态',
    created_at datetime         not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_piece_id(piece_id)
)
    engine = innodb
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '片块配置项';

-- -----------------------------------------------------
-- admin_menus
-- 后台管理菜单
-- -----------------------------------------------------
drop table if exists admin_menus;
create table admin_menus (
    id     mediumint unsigned not null auto_increment,
    level  tinyint unsigned   not null default '1' comment '级别',
    pid    mediumint unsigned not null default '0' comment '父级菜单',
    seq_no tinyint unsigned   not null default '0' comment '序号',
    icon   varchar(80)        not null default '' comment '图标',
    name   varchar(30)        not null default '' comment '名称',
    url    varchar(150)       not null default '' comment '链接',
    status tinyint            not null default '1' comment '状态：1-启用，0-禁用',
    primary key (id),
    index idx_level(level),
    index idx_pid(pid),
    index idx_seq_no(seq_no)
)
    engine = innodb
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment ='后台菜单表';

insert into admin_menus
values (1, 1, 0, 0, 'el-icon-s-home', '首页', '/home', '1');
insert into admin_menus
values (2, 1, 0, 99, 'el-icon-setting', '系统管理', '', '1');
insert into admin_menus
values (3, 1, 0, 0, 'el-icon-menu', '商品管理', '/pieces', '1');
insert into admin_menus
values (4, 1, 0, 0, 'el-icon-menu', '订单管理', '/pieces', '1');
insert into admin_menus
values (5, 1, 0, 0, 'el-icon-menu', '商户管理', '/pieces', '1');
insert into admin_menus
values (6, 1, 0, 0, 'el-icon-menu', '营销管理', '/pieces', '1');
insert into admin_menus
values (7, 1, 0, 0, 'el-icon-menu', '分销管理', '/pieces', '1');
insert into admin_menus
values (null, 2, 2, 0, 'el-icon-s-custom', '账号管理', '/admin-user', '1');
insert into admin_menus
values (null, 2, 2, 1, 'el-icon-s-grid', '角色管理', '/role', '1');
insert into admin_menus
values (null, 2, 2, 2, 'el-icon-s-grid', '权限管理', '/power', '1');
insert into admin_menus
values (null, 2, 2, 3, 'el-icon-menu', '菜单管理', '/menu', '1');
insert into admin_menus
values (null, 1, 0, 0, 'el-icon-menu', '片段管理', '/pieces', '1');
insert into admin_menus
values (null, 2, 3, 0, 'el-icon-s-grid', '商品列表', '/goods', '1');
insert into admin_menus
values (null, 2, 3, 1, 'el-icon-s-grid', '分类列表', '/category', '1');
insert into admin_menus
values (null, 2, 3, 2, 'el-icon-s-grid', '商品规格项', '/goods-spec', '1');
insert into admin_menus
values (null, 2, 4, 0, 'el-icon-s-order', '订单列表', '/order', '1');
insert into admin_menus
values (null, 2, 4, 1, 'el-icon-s-comment', '评论列表', '/goods-comment', '1');
insert into admin_menus
values (null, 2, 5, 0, 'el-icon-s-grid', '商户列表', '/merchant', '1');
insert into admin_menus
values (null, 2, 5, 1, 'el-icon-s-grid', '品牌列表', '/brand', '1');
insert into admin_menus
values (null, 2, 6, 0, 'el-icon-s-grid', '秒杀活动', '/miaosha', '1');
insert into admin_menus
values (null, 2, 6, 1, 'el-icon-s-grid', '优惠券', '/coupon', '1');
insert into admin_menus
values (null, 2, 6, 2, 'el-icon-s-grid', '优惠券领取记录', '/coupon-record', '1');



-- ----------------------------
-- admin_users
-- 后台登录表
-- ----------------------------
drop table if exists admin_users;
create table admin_users (
    id            int unsigned    not null auto_increment,
    name          varchar(20)     not null default '' comment '登录用户名',
    nick          varchar(20)     not null default '' comment '昵称',
    password      varchar(40)     not null default '' comment '密码',
    salt          varchar(12)     not null default '' comment '加密盐',
    mobile        bigint          not null default 0 comment '手机号',
    status        tinyint         not null default 0 comment '账号状态：0-禁用、1-启用',
    last_login_ip bigint unsigned not null default 0 comment '上次登录IP',
    last_login_at datetime        not null default CURRENT_TIMESTAMP comment '上次登录时间',
    created_at    datetime        not null default CURRENT_TIMESTAMP comment '注册时间',
    updated_at    datetime        not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at    datetime                 default null comment '删除时间',
    primary key (id),
    unique index idx_name(name),
    unique index idx_nick(nick),
    index idx_created_at(created_at),
    index idx_deleted_at(deleted_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '后台登录表';
insert into admin_users (id, name, nick, status)
values ('admin', 'admin', 1);

-- ----------------------------
-- admin_roles
-- 角色
-- ----------------------------
drop table if exists admin_roles;
create table admin_roles (
    id         int unsigned not null auto_increment,
    name       varchar(20)  not null default '' comment '角色名',
    title      varchar(50)  not null default '角色头衔',
    deleted_at datetime              default null comment '删除时间',
    primary key (id),
    unique index idx_name(name),
    unique index idx_title(title)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '后台角色表';
insert into admin_roles (id, name, title)
values (1, 'admin', '管理员'),
    (11, 'coo', '运营总监'),
    (12, 'operator', '运营专员'),
    (13, 'cmo', '市场总监'),
    (14, 'marketer', '市场专员');

-- ----------------------------
-- admin_user_roles
-- 用户角色
-- ----------------------------
drop table if exists admin_user_roles;
create table admin_user_roles (
    id            int unsigned not null auto_increment,
    admin_user_id int unsigned not null default 0 comment '用户ID',
    admin_role_id int unsigned not null default 0 comment '角色ID',
    primary key (id),
    index idx_admin_user_id(admin_user_id),
    index idx_admin_role_id(admin_role_id)
)
    engine = InnoDB
    auto_increment = 101
    collate = utf8mb4_unicode_ci comment = '用户角色';
insert into admin_user_roles (id, admin_user_id, admin_role_id)
values (1, 1, 1);

-- ----------------------------
-- permission_groups
-- 权限分组
-- ----------------------------
drop table if exists permission_groups;
create table permission_groups (
    id         int unsigned not null auto_increment,
    name       varchar(20)  not null default '' comment '角色名',
    level      smallint     not null default 0,
    pid        smallint     not null default 0,
    seq_no     smallint     not null default 0,
    deleted_at datetime              default null comment '删除时间',
    primary key (id),
    index idx_name(name),
    index idx_level(level)
)
    engine = InnoDB
    auto_increment = 101
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '权限分组';
insert into permission_groups (id, name, level, pid)
values (1, '系统管理', 0, 0),
    (2, '基础管理', 1, 1),
    (3, '后台账号管理', 1, 1),
    (4, '角色管理', 1, 1),
    (5, '权限管理', 1, 1),
    (6, '菜单管理', 1, 1),
    (7, '用户管理', 1, 1),
    (21, '商品管理', 0, 0),
    (22, '商品管理', 1, 21),
    (23, '商品分类管理', 1, 21),
    (24, '订单管理', 1, 21),
    (31, '商户管理', 0, 0),
    (32, '商户管理', 1, 31),
    (33, '品牌管理', 1, 31),
    (34, '行业管理', 1, 31),
    (41, '内容管理', 0, 0),
    (42, '文章管理', 1, 41),
    (43, '片段管理', 1, 41),
    (51, '营销功能', 0, 0),
    (52, '优惠券管理', 1, 41),
    (101, '数据统计', 0, 0),
    (102, '基础统计', 1, 101);

-- ----------------------------
-- permissions
-- 权限
-- ----------------------------
drop table if exists permissions;
create table permissions (
    id         smallint unsigned not null auto_increment,
    group_id   smallint          not null default 0 comment '权限组ID',
    title      varchar(50)       not null default '' comment '权限标题',
    method     varchar(20)       not null default '' comment '操作的HTTP请求方法',
    uri        varchar(150)      not null default '' comment '权限对应的URI链接',
    controller varchar(50)       not null default '' comment '权限对应的控制器',
    action     varchar(50)       not null default '' comment '权限对应的动作方法',
    deleted_at datetime                   default null comment '删除时间',
    primary key (id),
    index idx_group_id(group_id),
    unique index idx_name(title)
)
    engine = InnoDB
    auto_increment = 101
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '权限表';
insert into permissions (id, title, group_id)
values (1, '管理员', 2);
insert into permissions (title, group_id, method, uri, controller, action)
values ('账号列表', 3, 'GET', '/admin-users', 'AdminUser', 'index'),
    ('添加账号', 3, 'POST', '/admin-user', 'AdminUser', 'create'),
    ('修改账号', 3, 'PUT', '/admin-user', 'AdminUser', 'update'),
    ('删除账号', 3, 'DELETE', '/admin-user', 'AdminUser', 'delete'),
    ('角色列表', 4, 'GET', '/roles', 'Role', 'index'),
    ('添加角色', 4, 'POST', '/role', 'Role', 'create'),
    ('修改角色', 4, 'PUT', '/role', 'Role', 'update'),
    ('删除角色', 4, 'DELETE', '/role', 'Role', 'delete'),
    ('权限列表', 5, 'GET', '/permissions', 'Permission', 'index'),
    ('添加权限', 5, 'POST', '/permission', 'Permission', 'create'),
    ('修改权限', 5, 'PUT', '/permission', 'Permission', 'update'),
    ('删除权限', 5, 'DELETE', '/permission', 'Permission', 'delete'),
    ('菜单列表', 6, 'GET', '/menus', 'Menu', 'index'),
    ('添加菜单', 6, 'POST', '/menu', 'Menu', 'create'),
    ('修改菜单', 6, 'PUT', '/menu', 'Menu', 'update'),
    ('删除菜单', 6, 'DELETE', '/menu', 'Menu', 'delete'),
    ('用户列表', 7, 'GET', '/users', 'User', 'index'),
    ('添加用户', 7, 'POST', '/user', 'User', 'create'),
    ('修改用户', 7, 'PUT', '/user', 'User', 'update'),
    ('删除用户', 7, 'DELETE', '/user', 'User', 'delete'),
    ('商品列表', 22, 'GET', '/goods', 'Goods', 'index'),
    ('添加商品', 22, 'POST', '/goods', 'Goods', 'create'),
    ('修改商品', 22, 'PUT', '/goods', 'Goods', 'update'),
    ('删除商品', 22, 'DELETE', '/goods', 'Goods', 'delete'),
    ('商品分类列表', 23, 'GET', '/goods-categories', 'GoodsCategory', 'index'),
    ('添加商品分类', 23, 'POST', '/goods-category', 'GoodsCategory', 'create'),
    ('修改商品分类', 23, 'PUT', '/goods-category', 'GoodsCategory', 'update'),
    ('删除商品分类', 23, 'DELETE', '/goods-category', 'GoodsCategory', 'delete'),
    ('订单列表', 24, 'GET', '/orders', 'Order', 'index'),
    ('订单详情', 24, 'GET', '/order', 'Order', 'detail'),
    ('导出订单列表', 24, 'GET', '/order/export', 'Order', 'export'),
    ('查看订单的所有商品', 24, 'GET', '/order/goods', 'Order', 'goods'),
    ('订单发货', 24, 'POST', '/order/deliver', 'Order', 'deliver'),
    ('订单退款', 24, 'POST', '/order/refund', 'Order', 'refund'),
    ('商户列表', 32, 'GET', '/merchants', 'Merchant', 'index'),
    ('添加商户', 32, 'POST', '/merchant', 'Merchant', 'create'),
    ('修改商户', 32, 'PUT', '/merchant', 'Merchant', 'update'),
    ('删除商户', 32, 'DELETE', '/merchant', 'Merchant', 'delete'),
    ('品牌列表', 33, 'GET', '/brands', 'Brand', 'index'),
    ('添加品牌', 33, 'POST', '/brand', 'Brand', 'create'),
    ('修改品牌', 33, 'PUT', '/brand', 'Brand', 'update'),
    ('删除品牌', 33, 'DELETE', '/brand', 'Brand', 'delete'),
    ('片块列表', 43, 'GET', '/pieces', 'Brand', 'index'),
    ('添加片块', 43, 'POST', '/piece', 'Brand', 'create'),
    ('修改片块', 43, 'PUT', '/piece', 'Brand', 'update'),
    ('删除片块', 43, 'DELETE', '/piece', 'Brand', 'delete'),
    ('片块配置项列表', 43, 'GET', '/piece-items', 'PieceItem', 'index'),
    ('添加片块配置项', 43, 'POST', '/piece-item', 'PieceItem', 'create'),
    ('修改片块配置项', 43, 'PUT', '/piece-item', 'PieceItem', 'update'),
    ('删除片块配置项', 43, 'DELETE', '/piece-item', 'PieceItem', 'delete'),
    ('启用片块配置项', 43, 'PUT', '/piece-item', 'PieceItem', 'enable'),
    ('禁用片块配置项', 43, 'PUT', '/piece-item', 'PieceItem', 'disable'),
    ('优惠券列表', 52, 'GET', '/coupons', 'Coupon', 'index'),
    ('添加优惠券', 52, 'POST', '/coupon', 'Coupon', 'create'),
    ('修改优惠券', 52, 'PUT', '/coupon', 'Coupon', 'update'),
    ('删除优惠券', 52, 'DELETE', '/coupon', 'Coupon', 'delete');

-- ----------------------------
-- admin_role_permissions
-- 角色权限
-- ----------------------------
drop table if exists admin_role_permissions;
create table admin_role_permissions (
    id            int unsigned not null auto_increment,
    admin_role_id int unsigned not null default 0 comment '角色ID',
    permission_id int unsigned not null default 0 comment '权限ID',
    primary key (id),
    unique index idx_admin_role_id(admin_role_id, permission_id),
    index idx_permission_id(permission_id)
)
    engine = InnoDB
    auto_increment = 101
    collate = utf8mb4_unicode_ci comment = '角色权限';

-- ----------------------------
-- admin_role_menus
-- 角色菜单
-- ----------------------------
drop table if exists admin_role_menus;
create table admin_role_menus (
    id            int unsigned not null auto_increment,
    admin_role_id int unsigned not null default 0 comment '角色ID',
    admin_menu_id int unsigned not null default 0 comment '菜单ID',
    primary key (id),
    unique index idx_admin_role_menu_id(admin_role_id, admin_menu_id),
    index idx_admin_menu_id(admin_menu_id)
)
    engine = InnoDB
    auto_increment = 101
    collate = utf8mb4_unicode_ci comment = '角色菜单';


-- ----------------------------
-- users
-- 用户表
-- ----------------------------
drop table if exists users;
create table users (
    id                      int unsigned            not null auto_increment,
    open_id                 varchar(128)            not null default '' comment '微信小程序对应的open_id',
    union_id                varchar(128)            not null default '' comment '微信对应的union_id',
    session_key             varchar(150)            not null default '' comment '小程序会话密钥',
    nick                    varchar(50)             not null default '' comment '昵称',
    mobile                  bigint                  not null default 0 comment '手机号',
    real_name               varchar(16)             not null default '' comment '真实姓名',
    avatar                  varchar(150)            not null default '' comment '头像地址',
    referer_wx_code_url     varchar(150)            not null default '' comment '推广码地址',
    referrer_id             int unsigned            not null default 0 comment '上级推荐用户ID',
    from_salesman_admin_id  int unsigned            not null default 0 comment '推荐的业务员后台账号ID（如果是业务员）',
    salesman_admin_id       int unsigned            not null default 0 comment '关联的业务员后台账号ID（如果是业务员）',
    profit_sharing_receiver tinyint unsigned        not null default 0 comment '是否已添加分账接收方',
    mch_id                  int unsigned            not null default 0 comment '商户ID',
    address                 varchar(150)            not null default '' comment '地址',
    money                   decimal(10, 2) unsigned not null default 0 comment '现金余额',
    points                  int                     not null default 0 comment '积分',
    commission              int unsigned            not null default 0 comment '佣金，单位：分',
    status                  tinyint                 not null default 0 comment '账号状态：0-禁用、1-启用',
    is_fake                 tinyint                 not null default 0 comment '是否假数据',
    type                    tinyint unsigned        not null default 0 comment '用户类型：0-普通用户、1-终端商户、2-合伙人、3-销售员、4-区域代理、5-区域配送商',
    use_type                tinyint unsigned        not null default 0 comment '使用用户类型：0-普通用户、1-分销商，分销商可临时切换至普通用户，普通用户固定只能是普通用户',
    stall                   int unsigned            not null default 0 comment '扫码活动摊位编号',
    channel                 int unsigned            not null default 0 comment '用户来源渠道编号',
    merge_to_id             int unsigned            not null default 0 comment '用户已合并到指定的用户ID',
    last_login_ip           bigint unsigned         not null default 0 comment '上次登录IP',
    last_login_at           datetime                not null default CURRENT_TIMESTAMP comment '上次登录时间',
    created_at_ip           bigint unsigned         not null default 0 comment '注册IP',
    created_at              datetime                not null default CURRENT_TIMESTAMP comment '注册时间',
    updated_at              datetime                not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at              datetime                         default null comment '删除时间',
    primary key (id),
    unique index open_id(open_id),
    index idx_union_id(union_id),
    index idx_nick(nick),
    index idx_mobile(mobile),
    index idx_merge_to_id(merge_to_id),
    index idx_from_salesman_admin_id (from_salesman_admin_id),
    index idx_salesman_admin_id (salesman_admin_id),
    index idx_created_at_ip(created_at_ip),
    index idx_created_at(created_at),
    index idx_updated_at(updated_at)
)
    engine = InnoDB
    auto_increment = 100001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '用户表';

-- ----------------------------
-- related_users
-- 其它应用或公众号关联的用户
-- ----------------------------
drop table if exists related_users;
create table related_users (
    id            int unsigned     not null auto_increment,
    user_id       int unsigned     not null default 0 comment '用户ID',
    related_type  tinyint unsigned not null default 0 comment '关联类型：1-小程序、2-公众号、3-APP',
    related_app   varchar(30)      not null default '' comment '关联应用的标志:ydcj-壹道持加公众号',
    session_key   varchar(150)     not null default '' comment '如果是关联小程序，小程序会话密钥',
    access_token  varchar(150)     not null default '' comment '如果是关联公众号，调用接口凭证',
    refresh_token varchar(150)     not null default '' comment '用户刷新access_token的token',
    openid        varchar(150)     not null default '' comment '应用对应的唯一标志',
    unionid       varchar(150)     not null default '' comment '微信用户在开发者账号下的所有应用的唯一标志',
    nick          varchar(30)      not null default '' comment '昵称',
    avatar        varchar(150)     not null default '' comment '头像',
    expired_at    datetime         not null default CURRENT_TIMESTAMP comment 'access_token过期时间',
    created_at    datetime         not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at    datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    unique index idx_user_id(user_id, related_type, related_app),
    index idx_related_type(related_type),
    index idx_related_app(related_app),
    index idx_openid(openid),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '其它应用或公众号关联的用户';

-- ----------------------------
-- user_referrers
-- 用户推荐人关系表
-- ----------------------------
drop table if exists user_referrers;
create table user_referrers (
    id          int unsigned     not null auto_increment,
    user_id     int unsigned     not null default 0 comment '用户ID',
    referrer_id int unsigned     not null default 0 comment '推荐人ID',
    tier        tinyint unsigned not null default 0 comment '推荐层级，1表示直接上级，2表示上级的上级推荐人',
    created_at  datetime         not null default CURRENT_TIMESTAMP comment '注册时间',
    updated_at  datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    unique index idx_user_referrer(user_id, referrer_id),
    unique index idx_user_tier(user_id, tier),
    index idx_referrer_id(referrer_id),
    index idx_tier(tier),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '用户推荐人关系表';

-- ----------------------------
-- from_channels
-- 推广来源渠道列表
-- ----------------------------
drop table if exists from_channels;
create table from_channels (
    id         int unsigned not null auto_increment,
    name       varchar(50)  not null default '' comment '渠道',
    created_at datetime     not null default CURRENT_TIMESTAMP comment '注册时间',
    updated_at datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_name(name),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '推广来源渠道列表';

-- ----------------------------
-- distributor_applications
-- 分销申请表
-- ----------------------------
drop table if exists distributor_applications;
create table distributor_applications (
    id               int unsigned     not null auto_increment,
    user_id          int              not null default 0 comment '用户ID',
    nick             varchar(50)      not null default '' comment '昵称',
    type             tinyint unsigned not null default 0 comment '用户类型：0-普通用户、1-分销商、2-合伙人',
    apply_type       tinyint unsigned not null default 0 comment '申请身份类型',
    from_salesman_admin_id int unsigned not null default 0 comment '推荐的业务员后台账号ID',
    referrer_id      int unsigned     not null default 0 comment '上线用户ID',
    referrer_nick    varchar(50)      not null default 0 comment '上线用户昵称',
    referrer_type    tinyint unsigned not null default 0 comment '上线用户类型',
    resell_level     tinyint unsigned not null default 0 comment '分销用户级别',
    status           tinyint unsigned not null default 0 comment '状态：0-待审核、1-审核通过、2-审核拒绝',
    name             varchar(50)      not null default '' comment '名称',
    address          varchar(150)     not null default '' comment '地址',
    contact_name     varchar(30)      not null default '' comment '联系人',
    contact_phone    varchar(30)      not null default '' comment '联系电话',
    business_license varchar(150)     not null default '' comment '营业执照',
    note             varchar(250)     not null default '' comment '备注',
    created_at       datetime         not null default CURRENT_TIMESTAMP comment '申请时间',
    updated_at       datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_user_id(user_id),
    index idx_nick(nick),
    index idx_referrer_id(referrer_id),
    index idx_created_at(created_at),
    index idx_updated_at(updated_at)
)
    engine = InnoDB
    auto_increment = 1001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '分销申请表';

-- ----------------------------
-- user_addresses
-- 用户地址表
-- ----------------------------
drop table if exists user_addresses;
create table user_addresses (
    id              int unsigned not null auto_increment,
    user_id         int          not null default 0 comment '用户ID',
    is_default      int          not null default 0 comment '是否默认地址',
    consignee_name  varchar(150) not null default '' comment '收货人姓名',
    consignee_phone varchar(150) not null default '' comment '收货人联系电话',
    province_code   int          not null default 0 comment '省级行政区划代码',
    city_code       int          not null default 0 comment '市级行政区划代码',
    county_code     int          not null default 0 comment '区县级行政区划代码',
    province        varchar(30)  not null default '' comment '省级行政区划',
    city            varchar(30)  not null default '' comment '市级行政区划',
    county          varchar(30)  not null default '' comment '区县级行政区划',
    address         varchar(100) not null default '' comment '详细地址',
    created_at      datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at      datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at      datetime              default null comment '删除时间',
    primary key (id),
    index idx_user_id(user_id),
    index idx_province_code(province_code),
    index idx_city_code(city_code),
    index idx_county_code(county_code),
    index idx_created_at(created_at),
    index idx_updated_at(updated_at)
)
    engine = InnoDB
    auto_increment = 1001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '用户地址表';


-- ----------------------------
-- districts
-- 行政区
-- ----------------------------
drop table if exists districts;
create table districts (
    id         int         not null AUTO_INCREMENT,
    level      tinyint     not null default 0 comment '层级',
    code       int         not null default 0 comment '行政区划代码',
    name       varchar(50) not null default '' comment '行政区划名',
    upper_code int         not null default 0 comment '上级行政区划代码',
    in_service tinyint     not null default 0 comment '是否在服务范围',
    primary key (id),
    index idx_level(level),
    index idx_code(code),
    index idx_name(name),
    index idx_upper_code(upper_code)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment ='行政区';

-- ----------------------------
-- logs
-- 日志表
-- ----------------------------
drop table if exists logs;
create table logs (
    id         int(11)      not null AUTO_INCREMENT,
    level      varchar(255) not null default '' comment '错误等级',
    uri        varchar(255) not null default '' comment '请求路径',
    method     varchar(8)   not null default '' comment '请求方法',
    query      text         not null comment '请求的 URL 参数',
    header     text         not null comment '请求的 HEADER 头参数',
    body       text         not null comment '请求的 body 内容',
    content    text         not null comment '日志内容',
    created_at datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    primary key (id),
    index idx_level(level),
    index idx_uri(uri),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment ='系统日志';


-- ----------------------------
-- files
-- 文件表
-- 所有文件（含图片）全保存该表，通过type、id联合索引一个类型对象的数据；
-- 一个对象类型图片多张有序通过sort字段关联
-- ----------------------------
drop table if exists files;
create table files (
    id         int unsigned      not null auto_increment,
    sort       smallint unsigned not null default 0 comment '排序',
    url        varchar(255)      not null default '' comment 'url',
    sha1       varchar(255)      not null default '' comment 'sha1加密值',
    size       bigint            not null default 0 comment '文件大小',
    file_ext   varchar(15)       not null default '' comment '文件后缀名',
    mime_type  varchar(100)      not null default '' comment '文件MIME类型',
    status     tinyint unsigned  not null default 1 comment '状态:0-已存档、1-在用',
    created_at datetime          not null default CURRENT_TIMESTAMP comment '创建时间',
    primary key (id),
    index idx_file_identify(sha1, size),
    index idx_url(url),
    index idx_created_at(created_at)
)
    engine = innodb
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment ='文件表';

-- ----------------------------
-- merchants
-- 商户表
-- ----------------------------
drop table if exists merchants;
create table merchants (
    id         int unsigned     not null auto_increment,
    name       varchar(50)      not null default '' comment '商户名',
    status     tinyint unsigned not null default 1 comment '状态:0-禁用、1-启用',
    created_at datetime         not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_name(name),
    index idx_created_at(created_at)
)
    engine = InnoDB
    auto_increment = 10001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '商户表';

-- ----------------------------
-- brands
-- 品牌表
-- ----------------------------
drop table if exists brands;
create table brands (
    id          int unsigned     not null auto_increment,
    merchant_id int unsigned     not null default 0 comment '所属商户ID',
    name        varchar(50)      not null default '' comment '品牌名',
    status      tinyint unsigned not null default 1 comment '状态:0-禁用、1-启用',
    created_at  datetime         not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at  datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_name(name),
    index idx_created_at(created_at)
)
    engine = InnoDB
    auto_increment = 10001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '品牌表';


-- ----------------------------
-- goods
-- 商品基础表，多个商品多个规格同一个基础数据
-- ----------------------------
drop table if exists goods;
create table goods (
    id                  int unsigned            not null auto_increment,
    title               varchar(150)            not null default '' comment '商品标题',
    cost_price          int unsigned            not null default 0 comment '商品成本价，单位：分',
    market_price        int unsigned            not null default 0 comment '商品市场价，单位：分',
    price               int unsigned            not null default 0 comment '商品价格，单位：分',
    retail_price        decimal(10, 2) unsigned not null default 0.00 comment '商品价格，单位：分',
    activity_price      int unsigned            not null default 0 comment '商品活动价格，单位：分',
    stock               int unsigned            not null default 0 comment '总库存',
    alarm_stock         int unsigned            not null default 0 comment '警戒库存',
    sale_num            int unsigned            not null default 0 comment '销量',
    virtual_sale_num    int unsigned            not null default 0 comment '虚拟销量',
    hot_points          int unsigned            not null default 0 comment '热度值',
    visit_num           int unsigned            not null default 0 comment '浏览量',
    visitor_num         int unsigned            not null default 0 comment '访客量',
    comment_num         int unsigned            not null default 0 comment '评论数',
    virtual_comment_num int unsigned            not null default 0 comment '虚拟评论数',
    category_id         int unsigned            not null default 0 comment '分类ID',
    merchant_id         int unsigned            not null default 0 comment '所属商户ID',
    brand_id            int unsigned            not null default 0 comment '所属品牌ID',
    freight             smallint unsigned       not null default 0 comment '运费',
    freight_free        tinyint unsigned        not null default 0 comment '是否包邮',
    status              tinyint                 not null default 0 comment '商品状态：0-下架、1-上架',
    visible_object      tinyint                 not null default 0 comment '可查看的对象：0-C端用户、1-B端用户',
    is_multi_spec       tinyint unsigned        not null default 0 comment '商品是否包含多规格属性',
    from_goods_id       int unsigned            not null default 0 comment '同源的商品ID',
    spec_data           varchar(200)            not null default '' comment '当前规格属性的json数据',
    cover               varchar(200)            not null default '' comment '封面主图',
    created_at          datetime                not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at          datetime                not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at          datetime                         default null comment '删除时间',
    primary key (id),
    index idx_category_id(category_id),
    index idx_stock(stock),
    index idx_alarm_stock(alarm_stock),
    index idx_created_at(created_at),
    index idx_deleted_at(deleted_at)
)
    engine = InnoDB
    auto_increment = 100001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '商品基础表';

-- ----------------------------
-- goods_pictures
-- 商品的图片
-- ----------------------------
drop table if exists goods_pictures;
create table goods_pictures (
    id       int unsigned not null auto_increment,
    goods_id int unsigned not null default 0 comment '商品ID',
    file_id  int unsigned not null default 0 comment '文件ID',
    seq_no   int unsigned not null default 0 comment '序号',
    type     varchar(50)  not null default '' comment '类型：cover-封面图、picture-详情图片',
    url      varchar(150) not null default '' comment '图片ID',
    primary key (id),
    unique index idx_goods_type_seq(goods_id, type, seq_no)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '商品的图片';


-- ----------------------------
-- goods_awards
-- 购买商品对应的奖励
-- ----------------------------
drop table if exists goods_awards;
create table goods_awards (
    id          int unsigned not null auto_increment,
    goods_id    int unsigned not null default 0 comment '商品ID',
    award_name  varchar(50)  not null default 0 comment '奖励名称：1级商户返利金额、2级商户返利金额、1级用户返利金额、2级用户返利金额、买家获得积分',
    award_value int unsigned not null default 0 comment '对应的奖励数值，金额类型单位：分',
    primary key (id),
    index idx_goods_id(goods_id)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '商品对应的奖励';

-- ----------------------------
-- goods_contents
-- 商品详情内容表
-- ----------------------------
drop table if exists goods_contents;
create table goods_contents (
    id       int unsigned not null auto_increment,
    goods_id int          not null default 0 comment '商品基础表主键ID',
    content  text         not null comment '当前商品内容描述',
    primary key (id),
    index idx_goods_id(goods_id)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '商品详情内容表';

-- ----------------------------
-- goods_categories
-- 商品分类
-- ----------------------------
drop table if exists goods_categories;
create table goods_categories (
    id     int unsigned not null auto_increment,
    pid    int          not null default 0 comment '上级分类ID',
    name   varchar(50)  not null default '' comment '分类名称',
    image  varchar(50)  not null default '' comment '分类图片',
    level  int          not null default 0 comment '分类层级',
    seq_no smallint     not null default 0 comment '排序',
    status tinyint      not null default 0 comment '状态：0-禁用、1-启用',
    primary key (id)
)
    engine = InnoDB
    auto_increment = 101
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '商品分类';

-- ----------------------------
-- goods_specs
-- 商品规格表
-- ----------------------------
drop table if exists goods_specs;
create table goods_specs (
    id     int unsigned not null auto_increment,
    name   varchar(50)  not null default '' comment '商品规格名称',
    status tinyint      not null default 0 comment '商品状态：0-下架、1-上架',
    primary key (id)
)
    engine = InnoDB
    auto_increment = 101
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '商品规格表';

-- ----------------------------
-- goods_spec_items
-- 商品规格项表
-- ----------------------------
drop table if exists goods_spec_items;
create table goods_spec_items (
    id            int unsigned not null auto_increment,
    goods_spec_id int          not null default 0 comment '商品规格ID',
    name          varchar(50)  not null default '' comment '商品规格项名称',
    status        tinyint      not null default 0 comment '商品状态：0-下架、1-上架',
    primary key (id)
)
    engine = InnoDB
    auto_increment = 101
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '商品规格表';

-- ----------------------------
-- goods_comments
-- 商品评论
-- ----------------------------
drop table if exists goods_comments;
create table goods_comments (
    id          int unsigned     not null auto_increment,
    user_id     int              not null default 0 comment '用户ID',
    order_id    int              not null default 0 comment '订单ID',
    order_no    varchar(50)      not null default '' comment '订单编号',
    goods_id    int              not null default 0 comment '商品ID',
    goods_title varchar(50)      not null default '' comment '商品名称',
    user_nick   varchar(30)      not null default 0 comment '用户昵称',
    pay_price   int unsigned     not null default 0 comment '商品实际支付单价',
    num         tinyint          not null default 0 comment '评论的商品购买的数量',
    is_virtual  tinyint          not null default 0 comment '是否虚拟评论',
    is_priority tinyint unsigned not null default 0 comment '是否优选评论',
    is_auto     tinyint unsigned not null default 0 comment '是否自动评论',
    score       tinyint unsigned not null default 0 comment '评论分数',
    status      tinyint          not null default 0 comment '状态：0-待审核、1-审核通过、2-审核不通过',
    content     varchar(500)     not null default '' comment '评论',
    created_at  datetime         not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at  datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_user_id(user_id),
    index idx_order_id(order_id),
    index idx_order_no(order_no),
    index idx_goods_id(goods_id),
    index idx_created_at(created_at)
)
    engine = InnoDB
    auto_increment = 101
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '商品评论';

-- ----------------------------
-- goods_comment_pictures
-- 评论的图片
-- ----------------------------
drop table if exists goods_comment_pictures;
create table goods_comment_pictures (
    id               int unsigned not null auto_increment,
    goods_comment_id int unsigned not null default 0 comment '商品ID',
    file_id          int unsigned not null default 0 comment '文件ID',
    seq_no           int unsigned not null default 0 comment '序号',
    url              varchar(150) not null default '' comment '图片ID',
    primary key (id),
    index idx_goods_comment_id(goods_comment_id)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '评论的图片';

-- ----------------------------
-- orders
-- 订单表
-- ----------------------------
drop table if exists orders;
create table orders (
    id                     int unsigned not null auto_increment,
    no                     varchar(50)  not null default '' comment '订单号',
    user_id                int unsigned not null default 0 comment '用户ID',
    merchant_id            int unsigned not null default 0 comment '商户ID',
    title                  varchar(150) not null default '' comment '订单首件商品标题',
    cover                  varchar(250) not null default '' comment '封面图',
    price                  int unsigned not null default 0 comment '订单原价，单位：分',
    pay_price              int unsigned not null default 0 comment '订单支付总价，单位：分',
    refund_fee             int unsigned not null default 0 comment '退款金额，单位：分',
    num                    int unsigned not null default 0 comment '订单商品总件数',
    coupon_id              int unsigned not null default 0 comment '订单使用的优惠券ID',
    user_coupon_id         int unsigned not null default 0 comment '订单使用的用户优惠券ID',
    use_points             int unsigned not null default 0 comment '订单使用的积分数量',
    is_advance_deliver     tinyint      not null default 0 comment '是否提前发货，即未支付就发货',
    visible_object         tinyint      not null default 0 comment '可查看的对象：0-C端用户、1-B端用户',
    status                 tinyint      not null default 0 comment '订单状态：0-待支付、1-已支付、2-已发货、3-客户已签收、-1-客户取消订单、-2-超时未付款关闭',
    refund_status          tinyint      not null default 0 comment '0-退款待审核、1-退款处理中、2-已退款、3-已拒绝，仅在has_refund>0时有意义',
    has_refund             tinyint      not null default 0 comment '是否有退款，0-无退款、1-全额退款、2-部分退款',
    has_return_goods       tinyint      not null default 0 comment '是否有退货，0-无退货、1-全部退货、2-部分退货',
    deliver_way            tinyint      not null default 0 comment '配送方式：1-门店自提、1-仓库配送',
    consignee_name         varchar(30)  not null default '' comment '收件人姓名',
    consignee_phone        varchar(30)  not null default '' comment '收件人电话',
    consignee_address      varchar(150) not null default '' comment '收件人地址',
    transaction_id         varchar(50)  not null default '' comment '微信支付订单号',
    commission_amount      int unsigned not null default 0 comment '分佣总金额，单位：分',
    note                   varchar(250) not null default '' comment '订单备注',
    user_note              varchar(200) not null default '' comment '订单用户备注',
    attach                 varchar(127) not null default '' comment '订单附加数据',
    paid_at                datetime              default null comment '支付时间',
    refund_deadline        datetime              default null comment '退款截止时间',
    stall                  int unsigned not null default 0 comment '用户扫码活动摊位编号',
    channel                int unsigned not null default 0 comment '下单用户来源渠道',
    referrer_id            int unsigned     not null default 0 comment '上线用户ID',
    from_salesman_admin_id int unsigned not null default 0 comment '推荐的业务员后台账号ID',
    salesman_admin_user_id int unsigned not null default 0 comment '业务员后台账号ID',
    activity_id            int unsigned not null default 0 comment '关联活动ID',
    deliver_at             datetime              default null comment '发货时间',
    created_at             datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at             datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at             datetime              default null comment '删除时间',
    primary key (id),
    unique index idx_no(no),
    index idx_user_id(user_id),
    index idx_merchant_id(merchant_id),
    index idx_from_salesman_admin_id (from_salesman_admin_id),
    index idx_activity_id(activity_id),
    index idx_pay_price(pay_price),
    index idx_status(status),
    index idx_created_at(created_at),
    index idx_updated_at(updated_at)
)
    engine = InnoDB
    auto_increment = 100001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '订单表';

-- ----------------------------
-- order_goods
-- 订单的商品数据
-- ----------------------------
drop table if exists order_goods;
create table order_goods (
    id                int unsigned     not null auto_increment,
    order_id          int unsigned     not null default 0 comment '关联的订单ID',
    user_id           int unsigned     not null default 0 comment '用户ID',
    merchant_id       int unsigned     not null default 0 comment '商户ID',
    goods_id          int unsigned     not null default 0 comment '商品ID',
    title             varchar(50)      not null default '' comment '商品标题',
    cover             varchar(200)     not null default '' comment '商品封面图',
    price             int unsigned     not null default 0 comment '商品单价，单位：分',
    total_price       int unsigned     not null default 0 comment '总价，单位：分（单价商品实际总支付价*件数）',
    pay_price         int unsigned     not null default 0 comment '商品实际支付单价，单位：分（需要计算订单优惠金额按比例分摊到每件后的实际总支付价格）',
    total_pay_price   int unsigned     not null default 0 comment '实际支付总价，单位：分（单价商品实际总支付价*件数）',
    use_points        int unsigned     not null default 0 comment '该商品使用的积分数量',
    refund_fee        int unsigned     not null default 0 comment '退款金额，单位：分',
    refund_num        int unsigned     not null default 0 comment '已退款件数',
    num               int unsigned     not null default 0 comment '商品件数',
    spec_data         varchar(200)     not null default '' comment '当前规格属性的json数据',
    has_refund        tinyint          not null default 0 comment '是否有退款，0-无退款、1-全额退款、2-部分退款',
    has_return_goods  tinyint          not null default 0 comment '是否有退货，0-无退货、1-全部退货、2-部分退货',
    commission        int unsigned     not null default 0 comment '单件分佣金额，单位：分',
    commission_amount int unsigned     not null default 0 comment '总分佣金额，单位：分',
    commented         tinyint unsigned not null default 0 comment '是否已评论',
    created_at        datetime         not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at        datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at        datetime                  default null comment '删除时间',
    primary key (id),
    index idx_order_id(order_id),
    index idx_user_id(user_id),
    index idx_merchant_id(merchant_id),
    index idx_goods_id(goods_id),
    index idx_created_at(created_at),
    index idx_deleted_at(deleted_at)
)
    engine = InnoDB
    auto_increment = 100001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '订单的商品数据';

-- ----------------------------
-- order_refunds
-- 订单退款表
-- ----------------------------
drop table if exists order_refunds;
create table order_refunds (
    id                    int unsigned not null auto_increment,
    no                    varchar(50)  not null default '' comment '退款单号',
    order_id              int unsigned not null default 0 comment '订单ID',
    order_no              varchar(50)  not null default '' comment '订单号',
    transaction_id        varchar(50)  not null default '' comment '微信支付订单号',
    refund_id             varchar(50)  not null default '' comment '微信退款单号',
    user_id               int unsigned not null default 0 comment '用户ID',
    merchant_id           int unsigned not null default 0 comment '商户ID',
    title                 varchar(150) not null default '' comment '订单首件商品标题',
    total_fee             int unsigned not null default 0 comment '订单支付总价，单位：分',
    refund_fee            int unsigned not null default 0 comment '退款总金额，单位：分',
    settlement_total_fee  int unsigned not null default 0 comment '应结订单金额，单位：分',
    settlement_refund_fee int unsigned not null default 0 comment '退款金额，单位：分',
    apply_order_status    tinyint      not null default 0 comment '申请退款操作时订单状态',
    visible_object        tinyint      not null default 0 comment '可查看的对象：0-C端用户、1-B端用户',
    status                tinyint      not null default 0 comment '订单状态：-9-未知错误、-2-退款异常、-1-取消退款 0-退款待审核、1-退款处理中、2-已退款、3-已拒绝',
    has_return_goods      tinyint      not null default 0 comment '是否有退货，0-无退货、1-全部退货、2-部分退货',
    refund_channel        varchar(50)  not null default '' comment '退款渠道',
    refund_recv_account   varchar(50)  not null default '' comment '退款入账账户',
    refund_request_source varchar(50)  not null default '' comment '退款发起来源',
    reason                varchar(250) not null default '' comment '退款理由',
    refunded_at           datetime              default null comment '退款到账时间',
    created_at            datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at            datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at            datetime              default null comment '删除时间',
    primary key (id),
    unique index idx_no(no),
    index idx_order_id(order_id),
    index idx_order_no(order_no),
    index idx_user_id(user_id),
    index idx_merchant_id(merchant_id),
    index idx_created_at(created_at),
    index idx_updated_at(updated_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '订单退款表';

-- ----------------------------
-- order_refund_goods
-- 订单退款关联商品表
-- ----------------------------
drop table if exists order_refund_goods;
create table order_refund_goods (
    id              int unsigned not null auto_increment,
    refund_no       varchar(50)  not null default '' comment '退款单号',
    order_id        int unsigned not null default 0 comment '订单ID',
    order_refund_id int unsigned not null default 0 comment '退款ID',
    user_id         int unsigned not null default 0 comment '用户ID',
    goods_id        int unsigned not null default 0 comment '商品ID',
    title           varchar(50)  not null default '' comment '商品标题',
    cover           varchar(200) not null default '' comment '商品封面图',
    refund_fee      int unsigned not null default 0 comment '退款金额，单位：分',
    refund_num      int unsigned not null default 0 comment '已退款件数',
    created_at      datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at      datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_refund_no(refund_no),
    index idx_order_id(order_id),
    index idx_order_refund_id(order_refund_id),
    index idx_goods_id(goods_id),
    index idx_user_id(user_id),
    index idx_created_at(created_at),
    index idx_updated_at(updated_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '订单退款关联商品表';

-- ----------------------------
-- order_commissions
-- 订单分佣记录
-- ----------------------------
drop table if exists order_commissions;
create table order_commissions (
    id                int unsigned     not null auto_increment,
    no                varchar(50)      not null default '' comment '分账单号',
    order_id          int unsigned     not null default 0 comment '订单ID',
    order_no          varchar(50)      not null default '' comment '订单号',
    transaction_id    varchar(50)      not null default '' comment '微信支付订单号',
    profit_sharing_id varchar(50)      not null default '' comment '微信分账单号',
    order_user_id     int unsigned     not null default 0 comment '下单用户ID',
    level             tinyint unsigned not null default 0 comment '分销用户级别',
    user_id           int unsigned     not null default 0 comment '获取佣金的用户ID',
    goods_id          int unsigned     not null default 0 comment '商品ID',
    title             varchar(50)      not null default '' comment '商品标题',
    num               int unsigned     not null default 0 comment '商品数量',
    refund_num        int unsigned     not null default 0 comment '退款商品数量',
    amount            int unsigned     not null default 0 comment '单个商品分佣金额，单位：分',
    total_amount      int unsigned     not null default 0 comment '分佣总金额，单位：分',
    status            tinyint          not null default 0 comment '状态：0-订单未支付、1-订单已支付、2-处理中、3-已分账成功',
    refund_status     tinyint          not null default 0 comment '退款状态：0-无退款、1-退款处理中、2-退款完成、3-退款被拒绝',
    can_draw_at       datetime                  default null comment '可以领取佣金的时间',
    drawn_at          datetime                  default null comment '领取佣金时间',
    paid_at           datetime                  default null comment '支付时间',
    created_at        datetime         not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at        datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_no(no),
    index idx_order_id(order_id),
    index idx_order_no(order_no),
    index idx_transaction_id(transaction_id),
    index idx_order_user_id(order_user_id),
    index idx_user_id(user_id),
    index idx_total_amount(total_amount),
    index idx_num(num),
    index idx_refund_num(refund_num),
    index idx_can_draw_at(can_draw_at),
    index idx_drawn_at(drawn_at),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '订单分佣记录';

-- ----------------------------
-- cart_items
-- 购物车商品
-- ----------------------------
drop table if exists cart_items;
create table cart_items (
    id             int unsigned not null auto_increment,
    user_id        int unsigned not null default 0 comment '用户ID',
    merchant_id    int unsigned not null default 0 comment '商户ID',
    goods_id       int unsigned not null default 0 comment '商品ID',
    price          int unsigned not null default 0 comment '商品单价，单位：分',
    num            int unsigned not null default 0 comment '商品数量',
    visible_object tinyint      not null default 0 comment '可查看的对象：0-C端用户、1-B端用户',
    created_at     datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at     datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at     datetime              default null comment '删除时间',
    primary key (id),
    index idx_user_goods(user_id, goods_id),
    index idx_merchant_id(merchant_id),
    index idx_goods_id(goods_id),
    index idx_created_at(created_at),
    index idx_deleted_at(deleted_at)
)
    engine = InnoDB
    auto_increment = 100001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '购物车商品';


-- ----------------------------
-- coupons
-- 优惠券
-- ----------------------------
drop table if exists coupons;
create table coupons (
    id               int unsigned     not null auto_increment,
    name             varchar(50)      not null default '' comment '优惠券名称',
    type             tinyint unsigned not null default 0 comment '优惠券类型：1-满减券、2-折扣券、3-满减叠加券（每满多少减多少，可叠加）、4-无门槛优惠券、5-送积分',
    total            int unsigned     not null default 0 comment '优惠券发放总数量，0 无限制',
    get_limit        int unsigned     not null default 0 comment '每用户可领数量，0 无限制',
    can_get_again    int unsigned     not null default 0 comment '用户使用完是否可再次领取',
    can_get_multiple int unsigned     not null default 0 comment '用户是否可领取多张（未使用也可以领取）',
    min_amount       int unsigned     not null default 0 comment '使用优惠券最低消费金额',
    value            int unsigned     not null default 0 comment '优惠券金额，为金钱时单位：分（也可以是赠送积分）；折扣券，这里填写折扣百分比，如：8折为80',
    usable_range     tinyint unsigned not null default 0 comment '使用范围：1-全部商品、2-指定商品、3-指定分类、4-指定商户全部商品',
    merchant_id      tinyint unsigned not null default 0 comment '指定商户时的商户ID',
    category_id      tinyint unsigned not null default 0 comment '指定分类时的分类ID',
    expire_type      tinyint unsigned not null default 0 comment '过期方式：1-固定时间、2-领取后X天失效',
    expire_day       tinyint unsigned not null default 0 comment '领取后X天失效方式，该字段为天数',
    status           tinyint          not null default 0 comment '状态：0-未启用、1-已启用、2-过期',
    visible_object   tinyint          not null default 0 comment '可查看的对象：0-C端用户、1-B端用户',
    start_get_at     datetime         not null default CURRENT_TIMESTAMP comment '开始可领取时间',
    end_get_at       datetime         not null default CURRENT_TIMESTAMP comment '截止可领取时间',
    expire_at        datetime                  default null comment '过期方式为固定时间的过期时间',
    created_at       datetime         not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at       datetime         not null default '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP comment '更新时间',
    deleted_at       datetime                  default null comment '删除时间',
    primary key (id),
    index idx_name(name),
    index idx_type(type),
    index idx_created_at(created_at),
    index idx_merchant_id(merchant_id),
    index idx_category_id(category_id)
)
    engine = InnoDB
    auto_increment = 100001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '优惠券';


-- ----------------------------
-- coupon_goods
-- 优惠券关联商品
-- ----------------------------
drop table if exists coupon_goods;
create table coupon_goods (
    id         int unsigned not null auto_increment,
    coupon_id  int unsigned not null default 0 comment '商品ID',
    goods_id   int unsigned not null default 0 comment '商品ID',
    created_at datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    deleted_at datetime              default null comment '删除时间',
    primary key (id),
    index idx_coupon_goods(coupon_id, goods_id),
    index idx_goods(goods_id),
    index idx_created_at(created_at)
)
    engine = InnoDB
    auto_increment = 100001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '优惠券关联商品';


-- ----------------------------
-- user_coupons
-- 用户拥有的优惠券
-- ----------------------------
drop table if exists user_coupons;
create table user_coupons (
    id         int unsigned not null auto_increment,
    user_id    int unsigned not null default 0 comment '用户ID',
    coupon_id  int unsigned not null default 0 comment '优惠券ID',
    status     tinyint      not null default 0 comment '状态：-1-过期、0-未用、1-已用',
    expire_at  datetime     not null default '0000-00-00 00:00:00' comment '过期时间',
    created_at datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at datetime              default null comment '删除时间',
    primary key (id),
    index idx_user_coupon(user_id, coupon_id),
    index idx_created_at(created_at)
)
    engine = InnoDB
    auto_increment = 100001
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '用户拥有的优惠券';


-- ----------------------------
-- top_up_logs
-- 充值记录
-- ----------------------------
drop table if exists top_up_logs;
create table top_up_logs (
    id         int unsigned            not null auto_increment,
    user_id    int unsigned            not null default 0 comment '用户ID',
    order_id   int unsigned            not null default 0 comment '对应订单ID',
    type       tinyint unsigned        not null default 0 comment '类型：1-充值、2-退款',
    status     tinyint unsigned        not null default 0 comment '对应订单状态',
    nick       varchar(20)             not null default '' comment '充值用户昵称',
    amount     decimal(10, 2) unsigned not null default 0 comment '充值金额',
    created_at datetime                not null default CURRENT_TIMESTAMP comment '创建时间',
    deleted_at datetime                         default null comment '删除时间',
    primary key (id),
    index idx_user_id(user_id),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '充值记录';

-- ----------------------------
-- point_logs
-- 积分明细记录
-- ----------------------------
drop table if exists point_logs;
create table point_logs (
    id              int unsigned      not null auto_increment,
    user_id         int unsigned      not null default 0 comment '用户ID',
    order_id        int unsigned      not null default 0 comment '对应订单ID',
    order_refund_id int unsigned      not null default 0 comment '对应订单退款ID',
    goods_id        int unsigned      not null default 0 comment '对应商品ID',
    num             int unsigned      not null default 0 comment '对应商品数量',
    points          int unsigned      not null default 0 comment '单件商品积分值',
    total_points    int unsigned      not null default 0 comment '总积分值',
    year            smallint unsigned not null default 0 comment '积分归属年份',
    type            tinyint unsigned  not null default 0 comment '类型: 1-收入、2-支出',
    `desc`          varchar(50)       not null default '' comment '类型描述',
    created_at      datetime          not null default CURRENT_TIMESTAMP comment '创建时间',
    deleted_at      datetime                   default null comment '删除时间',
    primary key (id),
    index idx_user_id(user_id),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '积分明细记录';


-- ----------------------------
-- user_year_points
-- 用户对应年份拥有的积分
-- ----------------------------
drop table if exists user_year_points;
create table user_year_points (
    id         int unsigned not null auto_increment,
    user_id    int unsigned not null default 0 comment '用户ID',
    year       int unsigned not null default 0 comment '积分归属年份',
    points     int unsigned not null default 0 comment '积分',
    status     int unsigned not null default 0 comment '状态：0-正常、1-已处理为过期',
    expire_at  datetime     not null default '0000-00-00 00:00:00' comment '过期时间',
    created_at datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    unique index idx_user_year(user_id, year),
    index idx_year(year),
    index idx_expire_at(expire_at),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '用户对应年份拥有的积分';


-- ----------------------------
-- comments
-- 评论
-- ----------------------------
drop table if exists comments;
create table comments (
    id         int unsigned     not null auto_increment,
    user_id    int unsigned     not null default 0 comment '评论用户ID',
    object     tinyint unsigned not null default 0 comment '评论对象：1-商品（同时包含订单信息）',
    object_id  int unsigned     not null default 0 comment '评论对象的主键ID',
    order_id   int unsigned     not null default 0 comment '订单ID',
    order_no   varchar(50)      not null default 0 comment '订单号',
    title      varchar(50)      not null default '' comment '商品名称',
    user_nick  varchar(30)      not null default 0 comment '用户昵称',
    pay_price  int unsigned     not null default 0 comment '商品实际支付单价',
    num        tinyint          not null default 0 comment '评论的商品购买的数量',
    is_virtual tinyint          not null default 0 comment '是否虚拟评论',
    score      tinyint unsigned not null default 0 comment '评论分数',
    status     tinyint          not null default 0 comment '状态：0-正常、1-已处理为过期',
    content    varchar(200)     not null default 0 comment '评论内容',
    created_at datetime         not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at datetime         not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at datetime                  default null comment '删除时间',
    primary key (id),
    index idx_object(object, object_id),
    index idx_object_id(object_id),
    index idx_score(score),
    index idx_user_id(user_id),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '评论';


-- ----------------------------
-- comment_pictures
-- 评论的图片
-- ----------------------------
drop table if exists comment_pictures;
create table comment_pictures (
    id         int unsigned not null auto_increment,
    comment_id int unsigned not null default 0 comment '商品ID',
    file_id    int unsigned not null default 0 comment '文件ID',
    seq_no     int unsigned not null default 0 comment '序号',
    url        varchar(150) not null default '' comment '图片ID',
    primary key (id),
    index idx_comment_id(comment_id)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '评论的图片';

-- ----------------------------
-- dakafanju_register_infos
-- 大咖饭局报名信息
-- ----------------------------
drop table if exists dakafanju_register_infos;
create table dakafanju_register_infos (
    id          int unsigned not null auto_increment,
    user_id     int unsigned not null default 0 comment '用户ID',
    salesman_id int unsigned not null default 0 comment '业务员ID',
    name        varchar(30)  not null default '' comment '用户姓名',
    phone       varchar(20)  not null default '' comment '联系电话',
    time        date         not null default '0000-00-00' comment '用餐时间',
    title       varchar(30)  not null default '' comment '职业头衔',
    salesman    varchar(20)  not null default '' comment '业务负责人',
    created_at  datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at  datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    deleted_at  datetime              default null comment '删除时间',
    primary key (id),
    index idx_user_id(user_id),
    index idx_salesman_id(salesman_id),
    index idx_name(name),
    index idx_phone(phone)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '大咖饭局报名信息';

-- ----------------------------
-- dakafanju_apply_infos
-- 大咖饭局申请信息
-- ----------------------------
drop table if exists dakafanju_apply_infos;
create table dakafanju_apply_infos (
    id              int unsigned not null auto_increment,
    admin_user_id   int unsigned not null default 0 comment '业务员后台用户ID',
    admin_user_nick varchar(50)  not null default '' comment '业务员昵称',
    time            datetime     not null default '0000-00-00 00:00:00' comment '用餐时间',
    place           varchar(50)  not null default '' comment '饭局地点',
    fund            int unsigned not null default 0 comment '经费',
    type            varchar(50)  not null default 0 comment '类型',
    person_number   int unsigned not null default 0 comment '人数',
    status          tinyint      not null default 0 comment '状态：0-待审核、1-已审核通过、2-审核不通过',
    created_at      datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at      datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_admin_user_id(admin_user_id)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '大咖饭局申请信息';

-- ----------------------------
-- dakafanju_apply_registers
-- 大咖饭局申请饭局关联的报名信息
-- ----------------------------
drop table if exists dakafanju_apply_registers;
create table dakafanju_apply_registers (
    id          int unsigned not null auto_increment,
    apply_id    int unsigned not null default 0 comment '申请信息ID',
    register_id int unsigned not null default 0 comment '报名信息ID',
    created_at  datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    primary key (id),
    index idx_apply_id(apply_id),
    index idx_register_id(register_id)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '大咖饭局申请饭局关联的报名信息';


-- ----------------------------
-- wx_code_urls
-- 微信小程序码缓存链接
-- ----------------------------
drop table if exists wx_code_urls;
create table wx_code_urls (
    id         int unsigned not null auto_increment,
    user_id    int unsigned not null default 0 comment '用户ID',
    type       varchar(50)  not null default '' comment '类型',
    page       varchar(150) not null default '' comment '对应页面',
    url        varchar(150) not null default '' comment '小程序码URL',
    expired_at datetime     not null default CURRENT_TIMESTAMP comment '过期时间',
    created_at datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at datetime     not null default CURRENT_TIMESTAMP comment '修改时间',
    primary key (id),
    index idx_user_type(user_id, type),
    index idx_type(type)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '微信小程序码缓存链接';

-- ----------------------------
-- activities
-- 活动列表
-- ----------------------------
drop table if exists `activities`;
create table `activities` (
    `id`         int unsigned      not null auto_increment,
    `name`       varchar(30)       not null default 0 comment '活动名称',
    `year`       smallint unsigned not null default 0 comment '活动年份',
    `month`      tinyint unsigned  not null default 0 comment '活动月份',
    `setting`    text              not null comment '设置内容，JSON格式',
    `status`     tinyint unsigned  not null default 1 comment '状态:0-未开始、1-进行中、2-已结束',
    `started_at` datetime          not null default '0000-00-00 00:00:00' comment '开始时间',
    `ended_at`   datetime          not null default '0000-00-00 00:00:00' comment '结束时间',
    `created_at` datetime          not null default CURRENT_TIMESTAMP comment '创建时间',
    `updated_at` datetime          not null default CURRENT_TIMESTAMP comment '更新时间',
    `deleted_at` datetime                   default null comment '删除时间',
    primary key (`id`),
    index `idx_name`(`name`),
    index `idx_created_at`(`created_at`),
    index `idx_ended_at`(`ended_at`)
)
    engine = innodb
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment ='活动';


-- ----------------------------
-- salesman_user_activity_relations
-- 业务员用户活动关联表
-- ----------------------------
drop table if exists salesman_user_activity_relations;
create table salesman_user_activity_relations (
    id          int unsigned not null auto_increment,
    salesman_id int unsigned not null default 0 comment '业务员ID',
    user_id     int unsigned not null default 0 comment '用户ID',
    activity_id varchar(50)  not null default '' comment '活动名',
    started_at  datetime     not null default '0000-00-00 00:00:00' comment '活动起始时间',
    ended_at    datetime     not null default '0000-00-00 00:00:00' comment '活动截止时间',
    created_at  datetime     not null default CURRENT_TIMESTAMP comment '创建时间',
    updated_at  datetime     not null default CURRENT_TIMESTAMP comment '更新时间',
    primary key (id),
    index idx_salesman_id(salesman_id),
    index idx_user_id(user_id),
    index idx_activity_id(activity_id),
    index idx_created_at(created_at)
)
    engine = InnoDB
    default charset = utf8mb4
    collate = utf8mb4_unicode_ci comment = '业务员用户活动关联表';