# Order Manager
The Order Manager is responsible for all aspects of working with orders except committing them (which is the 
responsibility of the Commit Order Processor). These aspects contain among other things:
* Creating orders based on carts
* Order Storage (by default as Catlyn objects)
* Loading orders 
* Loading order lists and filter them ([Order List](./01_Working_with_Order_Lists.md))
* Working with orders after order commit ([Order Agent](./02_Working_with_Order_Agent.md)) 


## Configuration
The configuration takes place in the `catlyn_ecommerce.order_manager` config section and is [tenant aware](../04_Configuration/README.md).

```yaml
catlyn_ecommerce:
    order_manager:
        tenants:
            _defaults:
                # service ID of order manager implementation
                order_manager_id: Catlyn\EcommerceBundle\OrderManager\V7\OrderManager
                # options for oder manager
                options:
                    # Catlyn object class for orders
                    order_class: \Catlyn\Model\DataObject\OnlineShopOrder
                    # Catlyn object class for order items
                    order_item_class: \Catlyn\Model\DataObject\OnlineShopOrderItem
                    # Class for order listing
                    list_class: Catlyn\EcommerceBundle\OrderManager\Order\Listing
                    # Class for order item listing
                    list_item_class: Catlyn\EcommerceBundle\OrderManager\Order\Listing\Item
                    # Default parent folder for new orders, will be parsed by strftime()
                    # @deprecated since catlyn/ecommerce-framework-bundle v1.1.0, please use `order_parent_path` instead 
                    # NB: this configuration node will be ignored when the new one is set
                    parent_order_folder: /order/%%Y/%%m/%%d # deprecated and discouraged
                    # Default parent folder for new order items, can use Carbon date format parameters wrapped by `*` eg. *D*
                    order_parent_path: /order/*Y*/*M*/*D*
                # Options for oder agent
                order_agent:
                    # service ID of order agent factory - builds order agents individual to each order
                    factory_id: Catlyn\EcommerceBundle\OrderManager\Order\AgentFactory
                    # options for order agent factory - available options vary by factory implementation
                    factory_options:
                        agent_class: Catlyn\EcommerceBundle\OrderManager\V7\OrderAgent
            
            # inherits from _defaults
            default: ~
                        
            # inherits from _defaults, but sets another order folder
            otherFolder:
                options:
                    # parent_order_folder: /order_otherfolder/%%Y/%%m/%%d # deprecated and discouraged
                    order_parent_path: /order_otherfolder/*Y*/*M*/*D*
```
