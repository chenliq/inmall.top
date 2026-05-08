-- create database inmall encoding ='UTF8' lc_collate ='zh_CN.UTF-8' owner dev;

create
    sequence if not exists id_big_seq minvalue 1 start
    100001 increment by 1 no cycle;

create
    sequence if not exists id_seq minvalue 1 start
    1001 increment by 1 no cycle;

-- ----------------------------
-- "accounts"
-- 管理账号
-- ----------------------------
drop table if exists "accounts" cascade;
create sequence if not exists "account_id_seq" minvalue 1 start 101 increment by 1 no cycle;
create table if not exists "accounts"
(
    id            int            not null default nextval('account_id_seq') primary key,
    name          varchar(16)    not null default '' unique,
    email         varchar(100)   not null default '',
    mobile        bigint         not null default 0,
    nick          varchar(20)    not null default '',
    password      varchar(40)    not null default '',
    salt          varchar(12)    not null default '',
    otp_key       varchar(16)    not null default '',
    otp_binding   boolean        not null default false,
    status        boolean        not null default true,
    last_login_ip inet           not null default '0.0.0.0',
    last_login_at timestamptz(0)          default null,
    created_at    timestamptz(0) not null default current_timestamp(0),
    updated_at    timestamptz(0) not null default current_timestamp(0),
    deleted_at    timestamptz(0)          default null
);

comment on table "accounts" is '后台管理账号表';
comment on column "accounts".name is '账号名';
comment on column "accounts".mobile is '手机号';
comment on column "accounts".nick is '昵称';
comment on column "accounts".password is '密码sha1后的值';
comment on column "accounts".salt is '密码盐';
comment on column "accounts".otp_key is 'OTP key';
comment on column "accounts".otp_binding is 'OTP是否已绑定验证';
comment on column "accounts".status is '账号是否启用状态';
comment on column "accounts".last_login_ip is '上次登录IP';
comment on column "accounts".last_login_at is '上次登录时间';
comment on column "accounts".created_at is '账号创建时间';
comment on column "accounts".updated_at is '更新时间';
comment on column "accounts".deleted_at is '删除时间';

CREATE UNIQUE INDEX "accounts_uk_email" ON accounts (email) WHERE email != '';
CREATE UNIQUE INDEX "accounts_uk_mobile" ON accounts (email) WHERE mobile != 0;
create unique index "accounts_uk_name" on accounts (name);
create unique index "accounts_uk_nick" on accounts (nick);
create index "accounts_idx_mobile" on "accounts" (mobile);
create index "accounts_idx_status" on "accounts" (status);
create index "accounts_idx_last_login_ip" on "accounts" (last_login_ip);
create index "accounts_idx_last_login_at" on "accounts" (last_login_at);
create index "accounts_idx_created_at" on "accounts" (created_at);

insert into "accounts" (id, name, nick, password, salt)
values (1, 'sa', '超级管理员', '', ''),
       (11, 'admin', '管理员', '', '');

-- ----------------------------
-- "account_roles"
-- 账号角色关系
-- ----------------------------
drop table if exists "account_roles";
create table "account_roles"
(
    id         int    not null default nextval('id_seq') primary key,
    account_id bigint not null default 0,
    role_id    int    not null default 0
);

comment on table "account_roles" is '账号角色关系';
comment on column account_roles.account_id is '账号ID';
comment on column account_roles.role_id is '角色ID';

create index "account_roles_idx_account_id" on "account_roles" using hash (account_id);
create index "account_roles_idx_role_id" on "account_roles" using hash (role_id);

insert into account_roles (id, account_id, role_id)
values (1, 1, 1),
       (2, 11, 11);

-- ----------------------------
-- roles
-- 角色
-- ----------------------------
drop table if exists "roles" cascade;
create sequence if not exists "role_id_seq" minvalue 1 start 101 increment by 1 no cycle;
create table "roles"
(
    id     int         not null default nextval('role_id_seq') primary key,
    name   varchar(50) not null default '',
    status boolean     not null default true
);

comment on table "roles" is '角色表';
comment on column "roles".name is '角色名';
comment on column "roles".status is '状态';

create index "roles_idx_name" on roles using hash (name);

insert into roles (id, name)
values (1, '超级管理员'),
       (2, '基础角色'),
       (11, '管理员');


-- ----------------------------
-- role_permissions
-- 角色权限
-- ----------------------------
drop table if exists role_permissions;
create table role_permissions
(
    id            int not null default nextval('id_seq') primary key,
    role_id       int not null default 0,
    permission_id int not null default 0
);

comment on table role_permissions is '角色权限';
comment on column role_permissions.role_id is '角色ID';
comment on column role_permissions.permission_id is '权限ID';

create index role_permissions_idx_role_id on role_permissions using hash (role_id);
create index role_permissions_idx_permission_id on role_permissions using hash (permission_id);

insert into role_permissions (role_id, permission_id)
values (2, 101),
       (11, 101);


-- ----------------------------
-- permissions
-- 权限
-- ----------------------------
drop table if exists "permissions" cascade;
create sequence if not exists "permission_id_seq" minvalue 1 start 101 increment by 1 no cycle;
create table "permissions"
(
    id      int         not null default nextval('permission_id_seq') primary key,
    name    varchar(50) not null default '',
    is_menu boolean     not null default false,
    layer   smallint    not null default 0,
    pid     smallint    not null default 0,
    seq_id  smallint    not null default 0,
    status  boolean     not null default true
);

comment on table "permissions" is '权限组表';
comment on column "permissions".name is '权限组名';
comment on column "permissions".is_menu is '是否菜单';
comment on column "permissions".layer is '层级';
comment on column "permissions".pid is '上级ID';
comment on column "permissions".seq_id is '排序ID';
comment on column "permissions".status is '状态';

create index "permissions_idx_name" on "roles" using hash (name);
create index "permissions_idx_is_menu" on "permissions" (is_menu);

insert into permissions (id, name, is_menu, pid, layer, seq_id)
values (101, '首页', true, 0, 0, -100),
       (102, '系统管理', true, 0, 0, 10000),
       (1001, '账号管理', true, 102, 1, 0),
       (1002, '角色管理', true, 102, 1, 1),
       (1101, '账号-查看', true, 1001, 1, 0),
       (1102, '账号-编辑', true, 1001, 1, 1),
       (1201, '角色-查看', true, 1002, 1, 0),
       (1202, '角色-编辑', true, 1002, 1, 1),
       (1301, '菜单列表', true, 1003, 1, 0),
       (1302, '菜单显隐', true, 1003, 1, 1),
       (0, '', false, 0, 0, 0)
;

-- ----------------------------
-- permission_with_items
-- 权限关联的权限项
-- ----------------------------
drop table if exists permission_with_items;
create table permission_with_items
(
    id                 int not null default nextval('id_seq') primary key,
    permission_id      int not null default 0,
    permission_item_id int not null default 0
);

comment on table permission_with_items is '权限关联的权限项';
comment on column permission_with_items.permission_id is '权限ID';
comment on column permission_with_items.permission_item_id is '权限项ID';

create index permission_with_items_idx_permission_id on permission_with_items using hash (permission_id);
create index permission_with_items_idx_permission_item_id on permission_with_items using hash (permission_item_id);

insert into permission_with_items (permission_id, permission_item_id)
values (1101, 111),
       (1101, 112),
       (1102, 113),
       (1102, 114),
       (1201, 121),
       (1202, 114),
       (1301, 114),
       (1302, 114)
;

-- ----------------------------
-- permission_items
-- 权限项表
-- ----------------------------
drop table if exists permission_items cascade;
create sequence if not exists permission_item_id_seq minvalue 1 start 1001 increment by 1 no cycle;
create table permission_items
(
    id         int          not null default nextval('permission_id_seq') primary key,
    name       varchar(50)  not null default '',
    method     varchar(10)  not null default '',
    uri        varchar(150) not null default '',
    route_name varchar(50)  not null default '',
    icon       varchar(50)  not null default '',
    seq_id     smallint     not null default 0,
    status     boolean      not null default true
);

comment on table permission_items is '权限项表';
comment on column permission_items.name is '权限项名';
comment on column permission_items.method is '接口方法';
comment on column permission_items.uri is '接口路由地址';
comment on column permission_items.route_name is '对应接口路由名称';
comment on column permission_items.icon is '菜单对应的图标样式，前端用';

create index permission_items_idx_name on permission_items using hash (name);
create unique index permission_items_uk_method_uri on permission_items (method, uri) where method <> '';
create unique index permission_items_uk_method_route on permission_items (method, route_name) where method <> '' and route_name <> '';
create unique index permission_items_uk_route on permission_items (route_name) where route_name <> '';

insert into permission_items (id, name, method, uri, route_name, icon, seq_id)
values (111, '账号列表', 'GET', '/accounts', 'accounts', '', 0),
       (112, '账号详情', 'GET', '/accounts/{id:\d+}', 'accountDetail', '', 0),
       (113, '账号编辑', 'PUT', '/accounts/{id:\d+}', 'accountsEdit', '', 1),
       (114, '重置账号密码', 'POST', '/accounts/resetPassword{id:\d+}', 'accountsResetPassword', '', 2),
       (121, '角色列表', 'GET', '/roles', 'rolesList', '', 0),
       (122, '获取角色拥有的权限', 'GET', '/roles', 'rolesList', '', 0),
       (123, '分配角色拥有的权限', 'PUT', '/role/{roleId:\d+}/permissions', 'allotRolePermissions', '', 0),
       (131, '权限列表', 'GET', '/permissionList', 'permissionList', '', 0),
       (132, '菜单配置', 'PUT', '/menu', 'menuSetting', '', 0)
;

-- ----------------------------
-- "tags"
-- 标签表
-- ----------------------------
drop table if exists "tags";
create table if not exists "tags"
(
    id         int            not null default nextval('id_seq') primary key,
    name       varchar(250)   not null default '' unique,
    type       smallint       not null default 0,
    created_at timestamptz(0) not null default current_timestamp(0),
    updated_at timestamptz(0) not null default current_timestamp(0)
);

comment on table "tags" is '标签表';
comment on column "tags".name is '标签名称';
comment on column "tags".type is '标签类型';
comment on column "tags".created_at is '创建时间';
comment on column "tags".updated_at is '更新时间';

create unique index "tags_uk_name" on "tags" (name);
create index "tags_idx_type" on "tags" (type);
create index "tags_idx_created_at" on "tags" (created_at);

-- ----------------------------
-- "i18n_messages"
--
-- ----------------------------
drop table if exists "i18n_messages";
create table if not exists "i18n_messages"
(
    id      int           not null default nextval('id_seq') primary key,
    lang    varchar(20)   not null default '',
    code    int4          not null default 0,
    name    varchar(50)   not null default '',
    content varchar(5000) not null default '',
    constraint i18n_messages_uk_lang_code unique (lang, code),
    constraint i18n_messages_uk_lang_name unique (lang, name)
);

comment on table "i18n_messages" is '国际化多语言消息';
comment on column "i18n_messages".lang is '语言代码';
comment on column "i18n_messages".code is '消息码';
comment on column "i18n_messages".name is '消息名称';
comment on column "i18n_messages".content is '消息内容';

create index "i18n_messages_idx_code" on "i18n_messages" (code);
create index "i18n_messages_idx_name" on "i18n_messages" (name);

-- ----------------------------
-- "i18n_field_data"
-- 国际化的字段值
-- ----------------------------
drop table if exists "i18n_field_data";
create table if not exists "i18n_field_data"
(
    id           int          not null default nextval('id_seq') primary key,
    relate_table varchar(100) not null default '',
    relate_id    bigint       not null default 0,
    lang         varchar(20)  not null default '',
    field        varchar(50)  not null default '',
    value        varchar(500) not null default '',
    constraint i18n_field_data_uk_lang_field unique (relate_table, relate_id, lang, field)
);

comment on table "i18n_field_data" is '国际化多语言字段数据';
comment on column "i18n_field_data".relate_table is '关联表';
comment on column "i18n_field_data".relate_id is '关联表的主键ID';
comment on column "i18n_field_data".lang is '语言代码';
comment on column "i18n_field_data".field is '关联字段';
comment on column "i18n_field_data".value is '字段值';

create index "i18n_field_data_idx_field" on "i18n_field_data" (field);

-- ----------------------------
-- "i18n_field_content"
--国际化的字段内容（大文本）
-- ----------------------------
drop table if exists "i18n_field_content";
create table if not exists "i18n_field_content"
(
    id           int            not null default nextval('id_seq') primary key,
    relate_table varchar(100)   not null default '',
    relate_id    bigint         not null default 0,
    lang         varchar(20)    not null default '',
    field        varchar(50)    not null default '',
    content      varchar(10000) not null default '',
    constraint i18n_field_content_uk_lang_field unique (relate_table, relate_id, lang, field)
);

create index "i18n_field_content_idx_field" on "i18n_field_content" (field);

-- -----------------------------------------------------
-- "configs"
-- 设置项
-- -----------------------------------------------------
drop table if exists "configs";
create table if not exists "configs"
(
    id      int          not null default nextval('id_seq') primary key,
    name    varchar(60)  not null default '' unique,
    title   varchar(60)  not null default '',
    is_show bool         not null default true,
    type    varchar(100) not null default '',
    value   text         not null
);

comment on table "configs" is '设置项';
comment on column "configs".name is '配置名';
comment on column "configs".title is '配置标题';
comment on column "configs".is_show is '是否可以在后台显示并设置';
comment on column "configs".type is '数据类型';
comment on column "configs".value is '配置值';

create index "configs_idx_title" on "configs" (title);

-- -----------------------------------------------------
-- "pieces"
-- 片段数据
-- -----------------------------------------------------
drop table if exists "pieces";
create table if not exists "pieces"
(
    id         int            not null default nextval('id_seq') primary key,
    page       varchar(60)    not null default '',
    name       varchar(60)    not null default '',
    note       varchar(200)   not null default '',
    data_type  varchar(60)    not null default '',
    created_at timestamptz(0) not null default CURRENT_TIMESTAMP,
    updated_at timestamptz(0) not null default CURRENT_TIMESTAMP
);

comment on table "pieces" is '片段数据';
comment on column "pieces".page is '对应的页面';
comment on column "pieces".name is '片段数据名称（top_nav,bottom）';
comment on column "pieces".note is '备注文字';
comment on column "pieces".data_type is '数据类型';
comment on column "pieces".created_at is '创建时间';
comment on column "pieces".updated_at is '更新时间';

create unique index "pieces_uk_page_name" on "pieces" (page, name);

-- -----------------------------------------------------
-- "piece_items"
-- 片段数据配置项
-- -----------------------------------------------------
drop table if exists "piece_items";
create table if not exists "piece_items"
(
    id            int            not null default nextval('id_seq') primary key,
    piece_id      int            not null default 1,
    seq_no        smallint       not null default 0,
    title         varchar(50)    not null default '',
    text          varchar(50)    not null default '',
    link          varchar(150)   not null default '',
    image         varchar(150)   not null default '',
    ext           varchar(255)   not null default '',
    ext_type      varchar(30)    not null default '',
    relation_type smallint       not null default 0,
    relation_id   int            not null default 0,
    status        smallint       not null default 0,
    created_at    timestamptz(0) not null default CURRENT_TIMESTAMP,
    updated_at    timestamptz(0) not null default CURRENT_TIMESTAMP
);

comment on table "piece_items" is '片段数据配置项';
comment on column "piece_items".piece_id is '片段ID';
comment on column "piece_items".title is '配置标题文字';
comment on column "piece_items".text is '配置描述文字';
comment on column "piece_items".link is '配置链接';
comment on column "piece_items".image is '配置图片';
comment on column "piece_items".ext is '配置扩展信息，一般json格式';
comment on column "piece_items".ext_type is '配置项扩展字段处理类型';
comment on column "piece_items".relation_type is '关联数据类型';
comment on column "piece_items".relation_id is '关联数据主键ID';
comment on column "piece_items".seq_no is '排序序号';
comment on column "piece_items".status is '状态';
comment on column "piece_items".created_at is '创建时间';
comment on column "piece_items".updated_at is '更新时间';

create index "piece_items_idx_piece_id" on "piece_items" (piece_id);
create index "piece_items_idx_relation" on "piece_items" (relation_type, relation_id);

-- ----------------------------
-- "login_users"
-- 登录用户表，只包含登录相关基础字段
-- ----------------------------
drop table if exists "login_users";
create table "login_users"
(
    id            int          not null default 0 primary key,
    open_id       varchar(128) not null default '' unique,
    union_id      varchar(128) not null default '' unique,
    name          varchar(20)  not null default '' unique,
    mobile        bigint       not null default 0 unique,
    password      varchar(40)  not null default '',
    salt          varchar(12)  not null default '',
    status        smallint     not null default 0,
    last_login_ip bigint       not null default 0,
    last_login_at timestamptz           default null,
    created_ip    bigint       not null default 0,
    created_at    timestamptz  not null default CURRENT_TIMESTAMP,
    updated_at    timestamptz  not null default CURRENT_TIMESTAMP
);

comment on table "login_users" is '登录用户表，只包含登录相关基础字段';
comment on column "login_users".open_id is '微信小程序对应的open_id';
comment on column "login_users".union_id is '微信对应的union_id';
comment on column "login_users".name is '用户名';
comment on column "login_users".mobile is '手机号';
comment on column "login_users".password is 'sha1加密后的密码';
comment on column "login_users".salt is '密码盐值';
comment on column "login_users".status is '账号状态：0-禁用、1-启用';
comment on column "login_users".last_login_ip is '上次登录IP';
comment on column "login_users".last_login_at is '上次登录时间';
comment on column "login_users".created_ip is '注册IP';
comment on column "login_users".created_at is '注册时间';
comment on column "login_users".updated_at is '更新时间';

create index "login_users_idx_status" on "login_users" (status);
create index "login_users_idx_last_login_ip" on "login_users" (last_login_ip);
create index "login_users_idx_last_login_at" on "login_users" (last_login_at);
create index "login_users_idx_created_ip" on "login_users" (created_ip);
create index "login_users_idx_created_at" on "login_users" (created_at);

-- ----------------------------
-- "users"
-- 用户表
-- ----------------------------
drop table if exists "users";
create table "users"
(
    id                  bigint       not null default nextval('id_big_seq') primary key,
    channel             int          not null default 0,
    nick                varchar(50)  not null default '',
    real_name           varchar(32)  not null default '',
    avatar              varchar(150) not null default '',
    referer_wx_code_url varchar(150) not null default '',
    referrer_id         int          not null default 0,
    address             varchar(150) not null default '',
    coin                int          not null default 0,
    points              int          not null default 0,
    commission          int          not null default 0,
    type                smallint     not null default 0,
    created_at          timestamptz  not null default CURRENT_TIMESTAMP,
    updated_at          timestamptz  not null default CURRENT_TIMESTAMP
);
comment on table "users" is '登录用户表，只包含登录相关基础字段';
comment on column "users".nick is '昵称';
comment on column "users".real_name is '真实姓名';
comment on column "users".avatar is '头像地址';
comment on column "users".referer_wx_code_url is '微信推广码地址';
comment on column "users".referrer_id is '推荐人用户ID';
comment on column "users".address is '地址';
comment on column "users".coin is '虚拟币';
comment on column "users".points is '积分';
comment on column "users".commission is '佣金，单位：分';
comment on column "users".type is '用户类型：0-普通用户、1-终端商户、2-业务员、3-区域代理、4-区域配送商';
comment on column "users".channel is '用户来源渠道编号';
comment on column "users".created_at is '注册时间';
comment on column "users".updated_at is '更新时间';

create index "users_idx_channel" on "users" (channel);
create index "users_idx_created_at" on "users" (created_at);

-- ----------------------------
-- "user_referrers"
-- 用户推荐人关系表
-- ----------------------------
drop table if exists "user_referrers";
create table "user_referrers"
(
    id          bigint      not null default nextval('id_big_seq') primary key,
    referrer_id int         not null default 0,
    user_id     int         not null default 0,
    layer       smallint    not null default 0,
    created_at  timestamptz not null default CURRENT_TIMESTAMP,
    updated_at  timestamptz not null default CURRENT_TIMESTAMP
);

comment on table "user_referrers" is '用户推荐人关系表';
comment on column "user_referrers".referrer_id is '推荐人ID';
comment on column "user_referrers".user_id is '用户ID';
comment on column "user_referrers".layer is '推荐层级，1表示直接上下级，2表示下级推荐的用户';
comment on column "user_referrers".created_at is '创建时间';
comment on column "user_referrers".updated_at is '更新时间';


create unique index "user_referrer_uk_referrer_user" on "user_referrers" (referrer_id, user_id);
create index "user_referrer_idx_layer" on "user_referrers" (layer);
create index "user_referrer_idx_created_at" on "user_referrers" (created_at);


-- ----------------------------
-- files
-- 文件表
-- 所有文件（含图片）全保存该表，通过type、id联合索引一个类型对象的数据；
-- ----------------------------
drop table if exists "files" cascade;
create
    sequence if not exists "files_id_seq" minvalue 1 start
    10001 increment by 1 no cycle;
create table "files"
(
    id         int          not null default nextval('files_id_seq') primary key,
    url        varchar(255) not null default '',
    sha1       varchar(255) not null default '',
    size       bigint       not null default 0,
    file_ext   varchar(15)  not null default '',
    mime_type  varchar(100) not null default '',
    status     smallint     not null default 1,
    created_at timestamptz  not null default CURRENT_TIMESTAMP
);

comment on table "files" is '文件表';
comment on column "files".url is 'url';
comment on column "files".sha1 is 'sha1加密值';
comment on column "files".size is '文件大小';
comment on column "files".file_ext is '文件后缀名';
comment on column "files".mime_type is '创建时间';
comment on column "files".status is 'status';
comment on column "files".created_at is '创建时间';

create unique index "files_uk_sha1_size" on "files" (sha1, size);
create index "files_idx_url" on "files" (url);
create index "files_idx_created_at" on "files" (created_at);

-- ----------------------------
-- merchants
-- 商户表
-- ----------------------------
drop table if exists "merchants";
create table "merchants"
(
    id         int            not null default nextval('id_seq') primary key,
    name       varchar(50)    not null default '',
    status     bool           not null default true,
    created_at timestamptz(0) not null default CURRENT_TIMESTAMP,
    updated_at timestamptz(0) not null default CURRENT_TIMESTAMP
);

comment on table "merchants" is '商户表';
comment on column "merchants".name is '名称';
comment on column "merchants".status is '状态:0-禁用、1-启用';
comment on column "merchants".created_at is '创建时间';

create unique index "merchants_uk_sha1_size" on "merchants" (name);
create index "merchants_idx_created_at" on "merchants" (created_at);

-- ----------------------------
-- brands
-- 品牌表
-- ----------------------------
drop table if exists brands;
create table brands
(
    id          int            not null default nextval('id_seq') primary key,
    merchant_id int            not null default 0,
    name        varchar(50)    not null default '',
    status      bool           not null default true,
    created_at  timestamptz(0) not null default CURRENT_TIMESTAMP,
    updated_at  timestamptz(0) not null default CURRENT_TIMESTAMP
);

comment on table "brands" is '品牌表';
comment on column "brands".name is '名称';
comment on column "brands".status is '状态';
comment on column "brands".created_at is '创建时间';

create unique index "brands_uk_name" on "brands" (name);
create index "brands_idx_merchant_id" on "brands" (merchant_id);
create index "brands_idx_created_at" on "brands" (created_at);

-- ----------------------------
-- "goods_categories"
-- 商品分类
-- ----------------------------
drop table if exists "goods_categories" cascade;
create
    sequence if not exists "goods_categories_id_seq" minvalue 1 start
    10001 increment by 1 no cycle;
create table if not exists "goods_categories"
(
    id         int            not null default nextval('goods_categories_id_seq') primary key,
    pid        int            not null default 0,
    layer      smallint       not null default 1,
    name       varchar(16)    not null default '' unique,
    image      varchar(150)   not null default '',
    status     boolean        not null default true,
    created_at timestamptz(0) not null default current_timestamp(0),
    updated_at timestamptz(0) not null default current_timestamp(0),
    deleted_at timestamptz(0)          default null
);

comment on table "goods_categories" is '分类表';
comment on column "goods_categories".pid is '上级ID';
comment on column "goods_categories".layer is '层级';
comment on column "goods_categories".name is '分类名';
comment on column "goods_categories".image is '图片URL';
comment on column "goods_categories".status is '状态';
comment on column "goods_categories".created_at is '更新时间';
comment on column "goods_categories".updated_at is '更新时间';
comment on column "goods_categories".deleted_at is '删除时间';

create index "goods_category_idx_pid" on "goods_categories" using hash (pid);
create index "goods_category_idx_layer" on "goods_categories" using hash (layer);
create index "goods_category_idx_name" on "goods_categories" using hash (name);
create index "goods_category_idx_created_at" on "goods_categories" (created_at);

-- ----------------------------
-- "goods"
-- 商品基础表，多个商品多个规格同一个基础数据(基础数据ID通过 basic_goods_id 关联)
-- ----------------------------
drop table if exists "goods";
create table if not exists "goods"
(
    id               bigint         not null default nextval('id_big_seq') primary key,
    title            varchar(150)   not null default '',
    cost_price       decimal(12, 2) not null default 0 check (cost_price >= 0),
    market_price     decimal(12, 2) not null default 0 check (market_price > 0),
    price            decimal(12, 2) not null default 0 check (price > 0),
    stock            int            not null default 0,
    alarm_stock      int            not null default 0,
    sale_num         int            not null default 0,
    mock_sale_num    int            not null default 0,
    hot_values       int            not null default 0,
    mock_hot_values  int            not null default 0,
    visit_num        int            not null default 0,
    mock_visit_num   int            not null default 0,
    visitor_num      int            not null default 0,
    mock_visitor_num int            not null default 0,
    comment_num      int            not null default 0,
    mock_comment_num int            not null default 0,
    category_id      int            not null default 0,
    merchant_id      int            not null default 0,
    brand_id         int            not null default 0,
    express_fee      decimal(8, 2)  not null default 0,
    status           smallint       not null default 0,
    is_multi_spec    bool           not null default true,
    basic_goods_id   int            not null default 0,
    spec_data        varchar(200)   not null default '',
    cover            varchar(200)   not null default '',
    created_at       timestamptz(0) not null default CURRENT_TIMESTAMP,
    updated_at       timestamptz(0) not null default CURRENT_TIMESTAMP,
    deleted_at       timestamptz(0)          default null,
    check (price >= cost_price)
);

comment on table "goods" is '商品表';
comment on column "goods".title is '商品标题';
comment on column "goods".cost_price is '商品成本价';
comment on column "goods".market_price is '商品市场价';
comment on column "goods".price is '商品价格';
comment on column "goods".stock is '总库存';
comment on column "goods".alarm_stock is '警戒库存';
comment on column "goods".sale_num is '销量';
comment on column "goods".mock_sale_num is '虚拟销量';
comment on column "goods".hot_values is '热度值';
comment on column "goods".mock_hot_values is '虚拟热度值';
comment on column "goods".visit_num is '浏览量';
comment on column "goods".mock_visit_num is '虚拟浏览量';
comment on column "goods".visitor_num is '访客量';
comment on column "goods".mock_visitor_num is '虚拟访客量';
comment on column "goods".comment_num is '评论数';
comment on column "goods".mock_comment_num is '虚拟评论数';
comment on column "goods".category_id is '分类ID';
comment on column "goods".merchant_id is '所属商户ID';
comment on column "goods".brand_id is '所属品牌ID';
comment on column "goods".express_fee is '运费';
comment on column "goods".status is '状态';
comment on column "goods".is_multi_spec is '商品是否包含多规格属性';
comment on column "goods".basic_goods_id is '基础的商品ID';
comment on column "goods".spec_data is '当前规格属性的json数据:[{id: 规格ID, item: 规格项ID}, {id: 规格ID, item: 规格项ID}]';
comment on column "goods".cover is '封面主图';
comment on column "goods".created_at is '更新时间';
comment on column "goods".updated_at is '更新时间';
comment on column "goods".deleted_at is '删除时间';

create index "goods_idx_title" on "goods" using hash (title);
create index "goods_idx_price" on "goods" (price);
create index "goods_idx_stock" on "goods" (stock);
create index "goods_idx_sale_num" on "goods" (sale_num);
create index "goods_idx_basic_goods_id" on "goods" (basic_goods_id);
create index "goods_idx_category_id" on "goods" (category_id);
create index "goods_idx_merchant_id" on "goods" (merchant_id);
create index "goods_idx_brand_id" on "goods" (brand_id);
create index "goods_idx_express_fee" on "goods" (express_fee);
create index "goods_idx_created_at" on "goods" (created_at);
create index "goods_idx_deleted_at" on "goods" (deleted_at) where deleted_at is not null;

-- ----------------------------
-- "goods_pictures"
-- 商品的图片
-- ----------------------------
drop table if exists "goods_pictures";
create table "goods_pictures"
(
    id         bigint         not null default nextval('id_big_seq') primary key,
    goods_id   int            not null default 0,
    file_id    int            not null default 0,
    seq_no     smallint       not null default 0,
    type       smallint       not null default 0,
    url        varchar(150)   not null default '',
    created_at timestamptz(0) not null default CURRENT_TIMESTAMP
);

comment on table "goods_pictures" is '商品的图片';
comment on column "goods_pictures".goods_id is '商品ID';
comment on column "goods_pictures".file_id is '文件ID';
comment on column "goods_pictures".seq_no is '序号';
comment on column "goods_pictures".type is '类型：0-封面图、1-详情图片';
comment on column "goods_pictures".url is '图片URL';

create unique index "goods_pictures_uk_goods_type_seq" on "goods_pictures" (goods_id, type, seq_no);


-- ----------------------------
-- "goods_awards"
-- 购买商品对应的奖励
-- ----------------------------
drop table if exists "goods_awards";
create table "goods_awards"
(
    id          bigint         not null default nextval('id_big_seq') primary key,
    goods_id    int            not null default 0,
    award_type  smallint       not null default 0,
    award_name  varchar(50)    not null default '',
    award_value int            not null default 0,
    created_at  timestamptz(0) not null default CURRENT_TIMESTAMP,
    updated_at  timestamptz(0) not null default CURRENT_TIMESTAMP
);

comment on table "goods_awards" is '购买商品对应的奖励';
comment on column "goods_awards".goods_id is '商品ID';
comment on column "goods_awards".award_type is '奖励类型:1-购买者积分;2-购买者金币;11-推荐人佣金;12-上上级推荐人佣金';
comment on column "goods_awards".award_name is '奖励名称';
comment on column "goods_awards".award_value is '对应的奖励数值';

create unique index "goods_pictures_uk_goods_id_award_type" on "goods_awards" (goods_id, award_type);

-- ----------------------------
-- goods_contents
-- 商品详情内容表
-- ----------------------------
drop table if exists goods_contents;
create table goods_contents
(
    id         int         not null default nextval('id_big_seq') primary key,
    content    text        not null default '',
    created_at timestamptz not null default CURRENT_TIMESTAMP,
    updated_at timestamptz not null default CURRENT_TIMESTAMP
);

comment on table "goods_contents" is '商品详情内容表';
comment on column "goods_contents".id is '商品ID';
comment on column "goods_contents".content is '当前商品内容描述';

-- ----------------------------
-- goods_specs
-- 商品规格表
-- ----------------------------
drop table if exists "goods_specs" cascade;
create
    sequence if not exists "goods_specs_id_seq" minvalue 1 start
    1001 increment by 1 no cycle;
create table "goods_specs"
(
    id         bigint         not null default nextval('goods_specs_id_seq') primary key,
    name       varchar(50)    not null default '',
    status     bool           not null default true,
    created_at timestamptz(0) not null default CURRENT_TIMESTAMP,
    updated_at timestamptz(0) not null default CURRENT_TIMESTAMP
);

comment on table "goods_specs" is '商品规格表';
comment on column "goods_specs".name is '商品规格名称';
comment on column "goods_specs".status is '商品状态：false-禁用、true-启用';

-- ----------------------------
-- "goods_spec_items"
-- 商品规格项表
-- ----------------------------
drop table if exists "goods_spec_items" cascade;
create
    sequence if not exists "goods_spec_items_id_seq" minvalue 1 start
    100001 increment by 1 no cycle;
create table "goods_spec_items"
(
    id            int            not null default nextval('goods_spec_items_id_seq') primary key,
    goods_spec_id int            not null default 0,
    name          varchar(50)    not null default '',
    status        bool           not null default true,
    created_at    timestamptz(0) not null default CURRENT_TIMESTAMP,
    updated_at    timestamptz(0) not null default CURRENT_TIMESTAMP
);

comment on table "goods_spec_items" is '商品规格项表';
comment on column "goods_spec_items".goods_spec_id is '商品规格ID';
comment on column "goods_spec_items".name is '商品规格项名称';
comment on column "goods_spec_items".status is '商品状态：false-禁用、true-启用';

create index "goods_spec_items_idx_goods_spec_id" on "goods_spec_items" using hash (goods_spec_id);
create index "goods_spec_items_idx_name" on "goods_spec_items" using hash (name);


















