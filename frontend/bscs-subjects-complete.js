let coursesGridQuizzes  = {'HTML Quiz': { color: 'orange-400', icon: 'fab fa-html5', questions: [
    { q: "HTML ka full form kya hai?", a: ["Hyper Text Markup Language", "High Text Machine Language", "Hyperlinks and Text Markup Language", "None"], c: 0 },
    { q: "HTML ka use kis liye hota hai?", a: ["Styling", "Structure", "Database", "Programming"], c: 1 },
    { q: "Heading tag konsa hai?", a: ["<h1>", "<head>", "<title>", "<p>"], c: 0 },
    { q: "Image insert karne ka tag?", a: ["<img>", "<image>", "<pic>", "<src>"], c: 0 },
    { q: "Link banane ka tag?", a: ["<a>", "<link>", "<href>", "<url>"], c: 0 },
    { q: "HTML file extension?", a: [".html", ".ht", ".web", ".page"], c: 0 },
    { q: "Line break tag?", a: ["<br>", "<break>", "<lb>", "<line>"], c: 0 },
    { q: "Table tag?", a: ["<table>", "<tab>", "<tr>", "<td>"], c: 0 },
    { q: "Form tag?", a: ["<form>", "<input>", "<label>", "<submit>"], c: 0 },
    { q: "HTML kaisa language hai?", a: ["Programming", "Markup", "Scripting", "Database"], c: 1 }
]},

'CSS Quiz': { color: 'blue-300', icon: 'fab fa-css3-alt', questions: [
    { q: "CSS ka full form?", a: ["Creative Style Sheet", "Cascading Style Sheets", "Computer Style Sheet", "Color Style Sheet"], c: 1 },
    { q: "CSS ka use kis liye hota hai?", a: ["Structure", "Design", "Database", "Server"], c: 1 },
    { q: "CSS file extension?", a: [".css", ".style", ".design", ".html"], c: 0 },
    { q: "Text color change karne ka property?", a: ["font-color", "color", "text-color", "style"], c: 1 },
    { q: "Background color property?", a: ["bgcolor", "background", "background-color", "color-bg"], c: 2 },
    { q: "Font size property?", a: ["text-size", "font-size", "size", "font"], c: 1 },
    { q: "CSS kaha likh sakte hain?", a: ["Inline", "Internal", "External", "All"], c: 3 },
    { q: "Class selector ka symbol?", a: ["#", ".", "@", "*"], c: 1 },
    { q: "ID selector ka symbol?", a: ["#", ".", "$", "&"], c: 0 },
    { q: "CSS ka latest version?", a: ["CSS2", "CSS3", "CSS5", "CSS6"], c: 1 }
]},

'C Language Quiz': { color: 'gray-500', icon: 'fas fa-code', questions: [
    { q: "C language kisne banayi?", a: ["Dennis Ritchie", "James Gosling", "Guido van Rossum", "Bjarne Stroustrup"], c: 0 },
    { q: "C kaisa language hai?", a: ["OOP", "Procedural", "Scripting", "Functional"], c: 1 },
    { q: "Main function syntax?", a: ["main()", "int main()", "void main()", "Both"], c: 3 },
    { q: "Header file include ka symbol?", a: ["#include", "@include", "$include", "&include"], c: 0 },
    { q: "Print function?", a: ["print()", "echo()", "printf()", "cout"], c: 2 },
    { q: "Loop example?", a: ["for", "while", "do-while", "All"], c: 3 },
    { q: "Array syntax?", a: ["int a[]", "int[] a", "array a", "a<int>"], c: 0 },
    { q: "C language compile hoti hai ya interpreted?", a: ["Compiled", "Interpreted", "Both", "None"], c: 0 },
    { q: "Comment syntax?", a: ["//", "/* */", "Both", "#"], c: 2 },
    { q: "C file extension?", a: [".c", ".cpp", ".cs", ".java"], c: 0 }
]},

'C# Quiz': { color: 'purple-500', icon: 'fas fa-laptop-code', questions: [
    { q: "C# kis company ne banaya?", a: ["Google", "Microsoft", "Apple", "IBM"], c: 1 },
    { q: "C# kaisa language hai?", a: ["OOP", "Procedural", "Scripting", "Markup"], c: 0 },
    { q: "C# kis platform par chalta hai?", a: [".NET", "JVM", "Node", "Python"], c: 0 },
    { q: "Main method syntax?", a: ["static void Main()", "main()", "start()", "run()"], c: 0 },
    { q: "Output print?", a: ["print()", "Console.WriteLine()", "echo()", "cout"], c: 1 },
    { q: "Variable type example?", a: ["int", "string", "bool", "All"], c: 3 },
    { q: "C# file extension?", a: [".cs", ".csharp", ".net", ".code"], c: 0 },
    { q: "Loop example?", a: ["for", "while", "foreach", "All"], c: 3 },
    { q: "Namespace ka use?", a: ["Grouping code", "Database", "Design", "Server"], c: 0 },
    { q: "C# kis framework ke sath use hota hai?", a: ["React", ".NET", "Angular", "Node"], c: 1 }
]},
    'React JS': { color: 'blue-400', icon: 'fab fa-react', questions: [
                { q: "React kya hai?", a: ["Framework", "Library", "Language", "OS"], c: 1 },
                { q: "JSX ka full form?", a: ["JavaScript XML", "Java Syntax", "JSON XML", "Pata nahi"], c: 0 },
                { q: "React mein state update ke liye kya use hota hai?", a: ["useState", "useEffect", "useContext", "useMemo"], c: 0 },
                { q: "React components mein data pass karne ko kya kehte hain?", a: ["Props", "State", "Params", "Flow"], c: 0 },
                { q: "Virtual DOM kisme hota hai?", a: ["Angular", "Vue", "React", "Sabhi mein"], c: 2 },
                { q: "React kisne banaya?", a: ["Google", "Facebook", "Microsoft", "Twitter"], c: 1 },
                { q: "Hooks kis version mein introduce hue?", a: ["16.8", "15.0", "17.2", "18.0"], c: 0 },
                { q: "Conditional rendering ke liye konsa operator best hai?", a: ["??", "&&", "||", "!"], c: 1 },
                { q: "React class component mein method override hota hai?", a: ["render", "start", "init", "build"], c: 0 },
                { q: "Key prop kisme jaruri hai?", a: ["Buttons", "Lists", "Inputs", "Divs"], c: 1 }
            ]},
    'JavaScript': { color: 'yellow-400', icon: 'fab fa-js', questions: [
                { q: "JS ek _____ language hai.", a: ["Static", "Compiled", "Interpreted", "Low-level"], c: 2 },
                { q: "typeof null kya hai?", a: ["null", "undefined", "object", "string"], c: 2 },
                { q: "ES6 kab aaya?", a: ["2014", "2015", "2016", "2013"], c: 1 },
                { q: "Variable scope 'let' kaisa hota hai?", a: ["Global", "Block", "Function", "Module"], c: 1 },
                { q: "NaN ka full form?", a: ["New and Nice", "Not a Number", "Not a Null", "Neutral"], c: 1 },
                { q: "Strict comparison operator?", a: ["=", "==", "===", "!=="], c: 2 },
                { q: "Array ki length check karne ke liye?", a: ["count()", "size", "length", "index"], c: 2 },
                { q: "Promise ke kitne states hote hain?", a: ["1", "2", "3", "4"], c: 2 },
                { q: "Arrow function syntax?", a: ["function()", "=>", "->", "call()"], c: 1 },
                { q: "Closure kisme banta hai?", a: ["Loops", "Functions", "Objects", "Classes"], c: 1 }
            ]},
    'Node JS': { color: 'green-500', icon: 'fab fa-node-js', questions: [
                { q: "Node.js kaisa environment hai?", a: ["Browser", "Server-side", "Database", "Compiler"], c: 1 },
                { q: "Package manager for Node?", a: ["pip", "npm", "composer", "apt"], c: 1 },
                { q: "Node kis language par built hai?", a: ["C#", "C++", "Java", "Python"], c: 1 },
                { q: "Event loop kya hai?", a: ["Single-threaded", "Multi-threaded", "Database loop", "Syntax error"], c: 0 },
                { q: "FileSystem module?", a: ["file", "fs", "path", "http"], c: 1 },
                { q: "Default port for HTTP?", a: ["80", "8080", "3000", "5000"], c: 0 },
                { q: "Callback hell se bachne ka tarika?", a: ["Loops", "Promises/Async", "Recursion", "Global Var"], c: 1 },
                { q: "Express kya hai?", a: ["Language", "Framework", "Database", "Editor"], c: 1 },
                { q: "Environment variables access karne ke liye?", a: ["process.env", "sys.env", "node.env", "app.env"], c: 0 },
                { q: "Node asynchronous hai ya synchronous?", a: ["Synchronous", "Asynchronous", "Both", "Pata nahi"], c: 1 }
            ]},

    
    'PHP Quiz': { color: 'indigo-400', icon: 'fab fa-php', questions: [    
                { q: "PHP script kaise shuru hoti hai?", a: ["<php", "<?php", "<script", "<?p"], c: 1 },
                { q: "Variable declare karne ka sign?", a: ["@", "#", "$", "&"], c: 2 },
                { q: "PHP kaisa scripting hai?", a: ["Client-side", "Server-side", "Browser-side", "Both"], c: 1 },
                { q: "Output print karne ke liye?", a: ["printf", "echo", "console.log", "print_r"], c: 1 },
                { q: "Array define syntax?", a: ["[]", "array()", "Both", "List"], c: 2 },
                { q: "Superglobals variable example?", a: ["$_GET", "$get", "get()", "fetch()"], c: 0 },
                { q: "MySQL se connect karne ki library?", a: ["mysqli", "pdo", "Both", "sqlconnect"], c: 2 },
                { q: "Session start function?", a: ["session_init()", "session_start()", "start_session()", "session()"], c: 1 },
                { q: "Concatenation operator?", a: ["+", ",", ".", "&"], c: 2 },
                { q: "Composer kya hai?", a: ["Editor", "Package Manager", "Compiler", "Database"], c: 1 }
          ]},
    'Java Quiz': { color: 'orange-600', icon: 'fab fa-java', questions: [
                { q: "Java kaisa language hai?", a: ["Functional", "OOP", "Procedural", "Scripting"], c: 1 },
                { q: "JDK ka full form?", a: ["Java Data Kit", "Java Development Kit", "Joint Dev Kit", "Java Design Kit"], c: 1 },
                { q: "Java main function syntax?", a: ["public static void main", "main()", "start main", "void main"], c: 0 },
                { q: "Final keyword kya karta hai?", a: ["Value change", "Prevents modification", "Deletes data", "Memory clean"], c: 1 },
                { q: "Inheritance ke liye konsa keyword?", a: ["extends", "implements", "this", "super"], c: 0 },
                { q: "Java kisne banaya?", a: ["James Gosling", "Guido van Rossum", "Dennis Ritchie", "Elon Musk"], c: 0 },
                { q: "JVM stands for?", a: ["Java Virtual Machine", "Java Very Mobile", "Java Visible Math", "Joint View Mach"], c: 0 },
                { q: "String constant pool kaha hota hai?", a: ["Stack", "Heap", "Registers", "Cache"], c: 1 },
                { q: "Interface mein methods default me kaise hote hain?", a: ["private", "protected", "public abstract", "static"], c: 2 },
                { q: "Exception handling block?", a: ["if-else", "try-catch", "for-loop", "switch"], c: 1 }
            ]},
    'Angular Quiz': { color: 'red-600', icon: 'fab fa-angular', questions: [
                { q: "Angular kya hai?", a: ["Library", "Framework", "OS", "DB"], c: 1 },
                { q: "Angular kis language par based hai?", a: ["JS", "TS", "Java", "Python"], c: 1 },
                { q: "Directive for two-way binding?", a: ["ngIf", "ngModel", "ngFor", "ngBind"], c: 1 },
                { q: "Decorator for a class to be a component?", a: ["@Inject", "@Component", "@NgModule", "@Output"], c: 1 },
                { q: "CLI command to create project?", a: ["ng new", "npm init", "angular create", "ng build"], c: 0 },
                { q: "Default data binding in Angular?", a: ["One-way", "Two-way", "Both", "None"], c: 0 },
                { q: "Parent to child data pass?", a: ["@Input", "@Output", "@View", "@Prop"], c: 0 },
                { q: "Angular developer company?", a: ["Microsoft", "Google", "Twitter", "Amazon"], c: 1 },
                { q: "Pipe symbol in template?", a: ["||", "/", "|", ":"], c: 2 },
                { q: "Reactive forms kisme aate hain?", a: ["FormsModule", "ReactiveFormsModule", "FormBuilder", "Pata nahi"], c: 1 }
            ]},
    'Vue JS Quiz': { color: 'emerald-500', icon: 'fab fa-vuejs', questions: [
                { q: "Vue.js founder?", a: ["Evan You", "Jordan Walke", "Dan Abramov", "Mark Z."], c: 0 },
                { q: "v-if aur v-show mein difference?", a: ["Same hain", "v-if renders/unrenders", "v-show slow hai", "None"], c: 1 },
                { q: "Vue reactive object?", a: ["reactive()", "ref()", "Both", "obj()"], c: 2 },
                { q: "Life cycle hook for mounted?", a: ["onLoad", "onMounted", "created", "init"], c: 1 },
                { q: "Vue CLI command?", a: ["vue create", "npm vue", "init vue", "build vue"], c: 0 },
                { q: "Template mein data dikhane ka syntax?", a: ["{}", "{{}}", "<>", "()"], c: 1 },
                { q: "Vue Router kya karta hai?", a: ["Database", "Navigation", "State", "Build"], c: 1 },
                { q: "Computed vs Methods?", a: ["No diff", "Computed caches", "Methods faster", "None"], c: 1 },
                { q: "Event listener directive?", a: ["v-on", "v-bind", "v-model", "v-if"], c: 0 },
                { q: "Prop validation kisme hoti hai?", a: ["Array", "Object", "Both", "String"], c: 2 }
            ]},
    'TypeScript Quiz': { color: 'blue-600', icon: 'fas fa-code', questions:[
                { q: "TS kya hai?", a: ["Subset of JS", "Superset of JS", "Compiler", "New JS"], c: 1 },
                { q: "File extension?", a: [".js", ".ts", ".tsx", "Both .ts and .tsx"], c: 3 },
                { q: "Any type kya hai?", a: ["Opt-out of type checking", "Strong type", "Specific type", "Number"], c: 0 },
                { q: "Interface define keyword?", a: ["class", "interface", "struct", "type"], c: 1 },
                { q: "Tuple example?", a: ["[1, 'hi']", "{1: 'hi'}", "(1, 2)", "Array"], c: 0 },
                { q: "Compile command?", a: ["tsc", "ts-node", "node", "npm compile"], c: 0 },
                { q: "Static typing fayda?", a: ["No speed", "Early error detection", "Less code", "Good design"], c: 1 },
                { q: "Union type symbol?", a: ["&", "|", "&&", "||"], c: 1 },
                { q: "Readonly keyword?", a: ["Mutable", "Immutable", "Static", "Global"], c: 1 },
                { q: "Abstract class object ban sakta hai?", a: ["Haan", "Nahi", "Sirf main me", "Pata nahi"], c: 1 }
            ]},

'Python Quiz': { color: 'orange-500', icon: 'fab fa-python', questions: [
        { q: "Python kis tarah ka language hai?", a: ["Compiled", "Interpreted", "Both", "None"], c: 1 },
        { q: "Python ka creator kaun hai?", a: ["James Gosling", "Guido van Rossum", "Dennis Ritchie", "Linus Torvalds"], c: 1 },
        { q: "Python mein list ka syntax?", a: ["{}", "()", "[]", "<>"], c: 2 },
        { q: "Python mein loop break ke liye?", a: ["exit", "break", "stop", "end"], c: 1 },
        { q: "Dictionary mein key:value?", a: ["True", "False", "List", "Tuple"], c: 0 },
        { q: "Lambda function ka use?", a: ["Anonymous", "Named", "Class", "Module"], c: 0 },
        { q: "Python mein file open?", a: ["fopen", "open()", "readfile", "file()"], c: 1 },
        { q: "List comprehension syntax?", a: ["[x for x in list]", "{x for x in list}", "(x for x in list)", "All"], c: 0 },
        { q: "Exception handling?", a: ["if-else", "try-except", "catch", "error"], c: 1 },
        { q: "Python version 3 ka major feature?", a: ["Print statement", "Print function", "Dict order", "All"], c: 3 }
    ]},
'C++ Quiz': { color: 'gray-600', icon: 'fas fa-cog', questions: [
        { q: "C++ kaisa language hai?", a: ["Procedural", "OOP", "Both", "Functional"], c: 2 },
        { q: "Main function return type?", a: ["void", "int", "string", "double"], c: 1 },
        { q: "Pointer declare kaise?", a: ["*int", "int*", "pointer<int>", "All"], c: 1 },
        { q: "Class ka access specifier?", a: ["public", "private", "protected", "All"], c: 3 },
        { q: "Virtual function ka use?", a: ["Polymorphism", "Encapsulation", "Inheritance", "Abstraction"], c: 0 },
        { q: "STL full form?", a: ["Standard Template Library", "Simple Template Library", "String Template", "None"], c: 0 },
        { q: "Constructor overloading?", a: ["Haan", "Nahi", "Partial", "Static"], c: 0 },
        { q: "Reference variable?", a: ["&int", "int&", "ref int", "All"], c: 1 },
        { q: "Namespace ka use?", a: ["Avoid name collision", "Memory management", "File handling", "Network"], c: 0 },
        { q: "Destructor kab call hota?", a: ["Start", "End of object", "Loop", "Main exit"], c: 1 }
    ]}
};