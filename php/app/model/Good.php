<?php

namespace app\model;

/**
 * Good 模型
 *
 * @package app\model
 *
 * @property int    id
 * @property string title            商品标题
 * @property float  cost_price       商品成本价
 * @property float  costPrice        商品成本价
 * @property float  market_price     商品市场价
 * @property float  marketPrice      商品市场价
 * @property float  price            商品价格
 * @property int    stock            总库存
 * @property int    alarm_stock      警戒库存
 * @property int    alarmStock       警戒库存
 * @property int    sale_num         销量
 * @property int    saleNum          销量
 * @property int    mock_sale_num    虚拟销量
 * @property int    mockSaleNum      虚拟销量
 * @property int    hot_values       热度值
 * @property int    hotValues        热度值
 * @property int    mock_hot_values  虚拟热度值
 * @property int    mockHotValues    虚拟热度值
 * @property int    visit_num        浏览量
 * @property int    visitNum         浏览量
 * @property int    mock_visit_num   虚拟浏览量
 * @property int    mockVisitNum     虚拟浏览量
 * @property int    visitor_num      访客量
 * @property int    visitorNum       访客量
 * @property int    mock_visitor_num 虚拟访客量
 * @property int    mockVisitorNum   虚拟访客量
 * @property int    comment_num      评论数
 * @property int    commentNum       评论数
 * @property int    mock_comment_num 虚拟评论数
 * @property int    mockCommentNum   虚拟评论数
 * @property int    category_id      分类ID
 * @property int    categoryId       分类ID
 * @property int    merchant_id      所属商户ID
 * @property int    merchantId       所属商户ID
 * @property int    brand_id         所属品牌ID
 * @property int    brandId          所属品牌ID
 * @property float  express_fee      运费
 * @property float  expressFee       运费
 * @property int    status           状态
 * @property bool   is_multi_spec    商品是否包含多规格属性
 * @property bool   isMultiSpec      商品是否包含多规格属性
 * @property int    basic_goods_id   基础的商品ID
 * @property int    basicGoodsId     基础的商品ID
 * @property string spec_data        当前规格属性的json数据:[{id: 规格ID, item: 规格项ID}, {id: 规格ID, item: 规格项ID}]
 * @property string specData         当前规格属性的json数据:[{id: 规格ID, item: 规格项ID}, {id: 规格ID, item: 规格项ID}]
 * @property string cover            封面主图
 * @property string created_at       更新时间
 * @property string createdAt        更新时间
 * @property string updated_at       更新时间
 * @property string updatedAt        更新时间
 * @property string deleted_at       删除时间
 * @property string deletedAt        删除时间
 */
class Good extends Base
{

}