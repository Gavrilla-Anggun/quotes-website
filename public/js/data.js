// Data default untuk quotes dan categories
const defaultCategories = [
    { id: 1, name: 'Motivation', color: 'blue', featured: true },
    { id: 2, name: 'Life', color: 'green', featured: true },
    { id: 3, name: 'Self', color: 'purple', featured: false },
    { id: 4, name: 'Love', color: 'pink', featured: true }
];

const defaultQuotes = [
    {
        id: 1,
        text: "Fokuslah pada solusi, bukan masalah.",
        author: "Angsel",
        category: "Motivation",
        featured: true,
        createdAt: new Date().toISOString()
    },
    {
        id: 2,
        text: "Jangan berharap jalan pintas menuju masa depan yang sukses, segala hal di dunia butuh proses",
        author: "Elgun.", 
        category: "Life",
        featured: true,
        createdAt: new Date().toISOString()
    },
    {
        id: 3,
        text: "Kamu jauh lebih kuat dari apa yang kamu pikirkan.",
        author: "Valishia",
        category: "Self",
        featured: false,
        createdAt: new Date().toISOString()
    },
    {
        id: 4,
        text: "Love is not what you say, it’s what you do.",
        author: "Gavrilla",
        category: "Love",
        featured: true,
        createdAt: new Date().toISOString()
    }
];