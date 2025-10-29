import {defaultConfig} from '@formkit/vue'
import {generateClasses} from "@formkit/themes";


export default defaultConfig({
    config: {
        classes: generateClasses({
            select: {
                input: 'form-select'
            },
            radio:{
                input: 'form-radio'
            },
            checkbox:{
                input: 'form-checkbox'
            },
            text:{
                input: 'form-checkbox'
            },
            textarea:{
                input: 'form-textarea'
            },
        })
    }
})
