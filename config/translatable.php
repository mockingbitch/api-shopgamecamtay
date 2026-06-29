<?php

return [

    /*
     * Nếu một field chưa có bản dịch cho locale đang yêu cầu, dùng locale này thay thế.
     * Shop ưu tiên tiếng Việt nên fallback về 'vi' (vd khách xem ?lang=en mà sản phẩm
     * chưa dịch EN thì trả nội dung tiếng Việt).
     */
    'fallback_locale' => 'vi',

    /*
     * Nếu vừa thiếu bản dịch locale yêu cầu vừa thiếu fallback_locale ở trên,
     * có dùng bất kỳ locale nào khác đang có giá trị hay không.
     */
    'fallback_any' => true,

];
